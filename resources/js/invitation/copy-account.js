export function copyAccount() {
    let timer;
    let destroyed = false;

    return {
        copying: false,
        copied: false,
        copyFailed: false,

        async copyNumber(number) {
            if (this.copying || destroyed) return;
            clearTimeout(timer);
            this.copying = true;
            this.copied = false;
            this.copyFailed = false;
            try {
                await navigator.clipboard.writeText(number);
                if (destroyed) return;
                this.copied = true;
                timer = setTimeout(() => { this.copied = false; }, 2000);
            } catch {
                this.copyFailed = true;
            } finally {
                this.copying = false;
            }
        },

        destroy() {
            destroyed = true;
            clearTimeout(timer);
        },
    };
}
