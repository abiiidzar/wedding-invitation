<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;
use ZipArchive;

class GuestImportFile
{
    private const HEADER = ['Nama', 'WhatsApp', 'Kategori', 'Alamat'];

    public static function example(string $format)
    {
        $rows = [self::HEADER, ['Ibu Ratna, S.Pd.', '081234567890', 'keluarga', 'Kota Bandung'], ['Bapak André', '', '', '']];
        $mime = $format === 'csv' ? 'text/csv; charset=UTF-8' : 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';

        return response()->streamDownload(function () use ($format, $rows) {
            if ($format === 'csv') {
                $stream = fopen('php://output', 'w');
                fwrite($stream, "\xEF\xBB\xBF");
                foreach ($rows as $row) {
                    fputcsv($stream, $row, ',', '"', '');
                }
                fclose($stream);
                return;
            }

            $book = new Spreadsheet();
            $sheet = $book->getActiveSheet();
            $sheet->fromArray($rows);
            $sheet->getStyle('B2:B501')->getNumberFormat()->setFormatCode('@');
            foreach (['A', 'B', 'C', 'D'] as $column) {
                $sheet->getColumnDimension($column)->setWidth(24);
            }
            (new XlsxWriter($book))->save('php://output');
            $book->disconnectWorksheets();
        }, 'contoh-tamu.'.$format, ['Content-Type' => $mime]);
    }

    public static function rows(UploadedFile $file): iterable
    {
        $source = strtolower($file->getClientOriginalExtension()) === 'csv'
            ? self::csv($file->path()) : self::xlsx($file->path());
        $first = true;
        foreach ($source as $row) {
            $row = array_map('strval', $row);
            if ($first && array_map(fn ($v) => strtolower(trim($v)), $row) === array_map('strtolower', self::HEADER)) {
                $first = false;
                continue;
            }
            $first = false;
            yield $row;
        }
    }

    private static function csv(string $path): iterable
    {
        $stream = fopen($path, 'rb');
        try {
            if (fread($stream, 3) !== "\xEF\xBB\xBF") {
                rewind($stream);
            }
            $offset = ftell($stream);
            $first = (string) fgets($stream);
            $separator = str_contains($first, ';') && count(str_getcsv($first, ';', '"', '')) > count(str_getcsv($first, ',', '"', '')) ? ';' : ',';
            fseek($stream, $offset);
            while (($row = fgetcsv($stream, null, $separator, '"', '')) !== false) {
                if (! mb_check_encoding($row, 'UTF-8') || str_contains(implode('', $row), "\0")) {
                    throw ValidationException::withMessages(['file' => 'Simpan CSV sebagai teks UTF-8.']);
                }
                yield $row;
            }
        } finally {
            fclose($stream);
        }
    }

    private static function xlsx(string $path): iterable
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw ValidationException::withMessages(['file' => 'Berkas XLSX tidak dapat dibaca.']);
        }
        $size = 0;
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $size += $zip->statIndex($i)['size'];
        }
        $zip->close();
        if ($size > 8 * 1024 * 1024) {
            throw ValidationException::withMessages(['file' => 'Isi XLSX terlalu besar. Gunakan lembar sederhana.']);
        }

        try {
            $reader = new Xlsx();
            $info = $reader->listWorksheetInfo($path)[0] ?? null;
            if (! $info || $info['totalRows'] > 501 || $info['totalColumns'] > 4) {
                throw ValidationException::withMessages(['file' => 'Gunakan lembar pertama dengan maksimal 500 tamu dan 4 kolom.']);
            }
            $reader->setLoadSheetsOnly($info['worksheetName']);
            $book = $reader->load($path);
            $sheet = $book->getSheet(0);
            foreach ($sheet->getRowIterator() as $line) {
                $row = [];
                foreach ($line->getCellIterator('A', 'D') as $cell) {
                    if ($cell->getDataType() === DataType::TYPE_FORMULA) {
                        throw ValidationException::withMessages(['file' => 'Gunakan nilai biasa, bukan rumus Excel.']);
                    }
                    $row[] = $cell->getFormattedValue();
                }
                yield $row;
            }
        } catch (ValidationException $error) {
            throw $error;
        } catch (\Throwable) {
            throw ValidationException::withMessages(['file' => 'Berkas XLSX tidak dapat dibaca. Gunakan contoh yang tersedia.']);
        } finally {
            if (isset($book)) {
                $book->disconnectWorksheets();
            }
        }
    }
}
