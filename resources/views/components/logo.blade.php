@props(['class' => 'h-9 w-9 rounded-lg'])

<img src="{{ asset('images/TechTalkLogo.jpg') }}" alt="TechTalk Training Center logo"
     class="shrink-0 object-cover {{ $class }}" {{ $attributes }} />
