async function post(url, body) {
    return fetch(url, {
        method: 'POST',
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify(body),
    });
}

function withLikeState(wish) {
    return { likes: 0, ...wish, liking: false, liked: false, likeFailed: false };
}

export function wishBoard(slug, token) {
    const url = slug && token ? `/invitation/${encodeURIComponent(slug)}/${encodeURIComponent(token)}/wishes` : null;

    return {
        wishes: [],
        newMsg: '',
        loading: false,
        submitting: false,
        loadFailed: false,
        error: '',

        async init() {
            if (!url || this.loading) return;
            this.loading = true;
            this.loadFailed = false;
            try {
                const response = await fetch(url, { headers: { Accept: 'application/json' } });
                const wishes = await response.json();
                if (!response.ok || !Array.isArray(wishes)) throw new Error();
                this.wishes = wishes.map(withLikeState);
            } catch {
                this.loadFailed = true;
            } finally {
                this.loading = false;
            }
        },

        async submitWish() {
            const message = this.newMsg.trim();
            if (!url || this.loading || this.loadFailed || this.submitting || !message) return;
            this.submitting = true;
            this.error = '';
            try {
                const response = await post(url, { message });
                const data = await response.json();
                if (response.status === 422) {
                    this.error = data.errors?.message?.[0] || 'Periksa kembali ucapan Anda.';
                } else if (response.ok && data.wish?.id) {
                    this.wishes.unshift(withLikeState(data.wish));
                    this.newMsg = '';
                } else {
                    this.error = 'Ucapan belum terkirim. Silakan coba lagi.';
                }
            } catch {
                this.error = 'Status pengiriman belum diketahui. Periksa koneksi dan muat ulang halaman.';
            } finally {
                this.submitting = false;
            }
        },

        async likeWish(wish) {
            if (!url || wish.liking || wish.liked) return;
            wish.liking = true;
            wish.likeFailed = false;
            try {
                const response = await post(`/wishes/${wish.id}/like`, { token });
                const data = await response.json();
                if (!response.ok || !Number.isInteger(data.likes)) throw new Error();
                wish.likes = data.likes;
                wish.liked = true;
            } catch {
                wish.likeFailed = true;
            } finally {
                wish.liking = false;
            }
        },
    };
}
