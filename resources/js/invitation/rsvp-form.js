export function rsvpForm(submitted = false) {
    return {
        submitted,
        submitting: false,
        error: '',
        form: { attend: 'hadir', count: '1', message: '' },

        async submit() {
            if (this.submitted || this.submitting || !this.slug || !this.token) return;

            this.submitting = true;
            this.error = '';
            try {
                const response = await fetch(`/invitation/${encodeURIComponent(this.slug)}/${encodeURIComponent(this.token)}/rsvp`, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        attendance: this.form.attend,
                        guest_count: this.form.attend === 'hadir' ? this.form.count : null,
                        message: this.form.message,
                    }),
                });
                const data = await response.json();
                if (response.ok && data.status === 'success') {
                    this.submitted = true;
                } else if (response.status === 422) {
                    this.error = Object.values(data.errors ?? {}).flat()[0] || 'Periksa kembali data konfirmasi.';
                } else if (response.status === 400 && data.message) {
                    this.error = data.message;
                } else if (response.status === 419) {
                    this.error = 'Sesi berakhir. Muat ulang halaman sebelum mengirim kembali.';
                } else {
                    this.error = 'Konfirmasi belum berhasil dikirim. Silakan coba lagi.';
                }
            } catch {
                this.error = 'Status konfirmasi belum diketahui. Periksa koneksi lalu muat ulang halaman.';
            } finally {
                this.submitting = false;
            }
        },
    };
}
