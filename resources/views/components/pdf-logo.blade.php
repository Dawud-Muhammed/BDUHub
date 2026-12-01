@props(['src' => null])
@inject('branding', 'App\Services\SchoolBrandingService')
<img src="{{ $branding->printableLogo($src) }}" alt="University logo" {{ $attributes }}>
