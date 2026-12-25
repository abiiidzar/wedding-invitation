export function countdown(targetDate) {
    const target = Date.parse(targetDate);
    let timer;

    return {
        days: 0, hours: 0, minutes: 0, seconds: 0,

        init() {
            if (!Number.isFinite(target)) return;

            const tick = () => {
                // Recalculate from the clock so a suspended tab catches up immediately.
                const remaining = Math.max(0, Math.floor((target - Date.now()) / 1000));
                this.days = Math.floor(remaining / 86400);
                this.hours = Math.floor(remaining / 3600) % 24;
                this.minutes = Math.floor(remaining / 60) % 60;
                this.seconds = remaining % 60;
                if (remaining > 0) timer = setTimeout(tick, 1000);
            };
            tick();
        },

        destroy() {
            clearTimeout(timer);
        },
    };
}
