@foreach(['bank_name' => 'Bank', 'account_number' => 'Nomor rekening', 'account_holder' => 'Nama pemilik'] as $key => $caption)
    <label>{{ $caption }}<input class="{{ $field }}" name="{{ $key }}" value="{{ $input($key, $item?->$key) }}" required></label>
@endforeach
