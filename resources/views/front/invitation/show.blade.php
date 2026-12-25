<x-layouts.guest :invitation="$invitation" :guest="$guest" :invitation-config="$invitationConfig" :main-event="$mainEvent" :sections="$sections">
    <x-front.hero :main-event="$mainEvent" :show-countdown="$sections['heroCountdown']" />
    @if($sections['couple'])
        <x-front.couple-profile :invitation="$invitation" />
    @endif
    @if($sections['timeline'])
        <x-front.love-story :invitation="$invitation" />
    @endif
    @if($sections['events'])
        <x-front.event-info :invitation="$invitation" />
    @endif
    @if($sections['countdown'])
        <x-front.countdown :invitation="$invitation" />
    @endif
    @if($sections['gallery'])
        <x-front.gallery-masonry :invitation="$invitation" />
    @endif
    @if($sections['gift'])
        <x-front.wedding-gift :wedding-gifts="$weddingGifts" :gifts-with-qr="$giftsWithQr" />
    @endif
    @if($sections['rsvp'])
        <x-front.rsvp-form :invitation="$invitation" :guest="$guest" />
    @endif
    @if($sections['wishes'])
        <x-front.wish-board :invitation="$invitation" :guest="$guest" />
    @endif
    <x-front.footer :invitation="$invitation" :main-event="$mainEvent" />
</x-layouts.guest>
