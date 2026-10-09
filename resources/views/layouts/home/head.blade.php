<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php($pageDescription = $metaDescription ?? (isset($pageStyle) ? config('page_headers.'.str_replace(['pages-templates-', '.css'], '', $pageStyle).'.description') : null) ?? config('site.description'))
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="theme-color" content="#0c4a79">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('templates/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('templates/assets/css/fontawesome.css') }}" rel="stylesheet">
    <link href="{{ asset('templates/assets/css/templatemo-edu-meeting.css') }}" rel="stylesheet">
    <link href="{{ asset('templates/assets/css/owl.css') }}" rel="stylesheet">
    <link href="{{ asset('templates/assets/css/lightbox.css') }}" rel="stylesheet">
    <link href="{{ asset('templates/assets/css/site-refinement.css') }}?v=6" rel="stylesheet">

<link rel="stylesheet" href="{{ asset('templates/assets/css/page-shared.css') }}?v=6">
@isset($pageStyle)
<link rel="stylesheet" href="{{ asset('templates/assets/css/pages/'.$pageStyle) }}?v=6">
@endisset
<link rel="stylesheet" href="{{ asset('templates/assets/css/pages/layouts-home-bot.css') }}?v=6">
<link rel="stylesheet" href="{{ asset('templates/assets/css/site-system.css') }}?v=6">

<link rel="stylesheet" href="{{ asset('templates/assets/css/page-utilities.css') }}?v=6">

<link rel="stylesheet" href="{{ asset('templates/assets/css/brand-refresh.css') }}?v=6">

<link rel="stylesheet" href="{{ asset('templates/assets/css/theme-polish.css') }}?v=3">
