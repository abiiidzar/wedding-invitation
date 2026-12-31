import Alpine from 'alpinejs';
import { copyAccount } from './invitation/copy-account.js';
import { countdown } from './invitation/countdown.js';
import { withMusic } from './invitation/music-player.js';
import { rsvpForm } from './invitation/rsvp-form.js';
import { wishBoard } from './invitation/wish-board.js';

window.Alpine = Alpine;

Alpine.data('eventPin', (point, editable = false) => {
    let dispose, stopped = false;
    return {
        failed: false,
        async init() {
            try {
                const { mountMap } = await import('./invitation/event-map.js');
                if (stopped) return;
                const map = mountMap(this.$refs.canvas, editable ? this.point : point,
                    editable ? coords => this.selectPoint(coords) : null,
                    () => { this.failed = true; dispose?.(); });
                dispose = map.dispose;
                if (editable) this.$watch('point', value => map.move(value));
            } catch {
                this.failed = true;
            }
        },
        destroy() { stopped = true; dispose?.(); },
    };
});

Alpine.data('withMusic', withMusic);
Alpine.data('countdown', countdown);
Alpine.data('rsvpForm', rsvpForm);
Alpine.data('wishBoard', wishBoard);
Alpine.data('copyAccount', copyAccount);
Alpine.start();
