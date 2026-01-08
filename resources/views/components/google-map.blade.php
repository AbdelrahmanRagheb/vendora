@props(['lat' => 0, 'lng' => 0, 'height' => '400px', 'zoom' => 15])

<div class="w-full rounded-lg shadow-sm overflow-hidden" style="height: {{ $height }};">
    <iframe
        width="100%"
        height="100%"
        frameborder="0"
        style="border:0"
        referrerpolicy="no-referrer-when-downgrade"
        src="https://www.google.com/maps/embed/v1/view?key=AIzaSyBFw0Qbyq9zTFTd-tUY6dZWTgaQzuU17R8&center={{ $lat }},{{ $lng }}&zoom={{ $zoom }}"
        allowfullscreen>
    </iframe>
</div>
