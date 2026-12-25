<x-layouts.guest :invitation="$invitation" :guest="$guest">
    <x-front.hero :invitation="$invitation" />
    <x-front.couple-profile :invitation="$invitation" />
    <x-front.love-story :invitation="$invitation" />
    <x-front.event-info :invitation="$invitation" />
    <x-front.countdown :invitation="$invitation" />
    <x-front.gallery-masonry :invitation="$invitation" />
    <x-front.wedding-gift :invitation="$invitation" />
    <x-front.rsvp-form :invitation="$invitation" :guest="$guest" />
    <x-front.wish-board :invitation="$invitation" :guest="$guest" />
    <x-front.footer :invitation="$invitation" />
</x-layouts.guest>
