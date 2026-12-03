@extends('layouts.app')
@section('title', 'Nimbusandco')
@section('meta_description', 'Healthcare Business Panel at Nimbusandco is how a Lisbon clinic opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Lisbon · Healthcare</p>
<h1>Healthcare Business Panel</h1>
<p>Healthcare Business Panel at Nimbusandco is how a Lisbon clinic opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Nimbusandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Nimbusandco keeps</h2>
<p class="lede">These six books are the operating record for Healthcare Business Panel. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Healthcare Business Panel</h3><p>Chart, Clinician, Fee, Location</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Healthcare Business Panel</h3><p>Patient, Chart, Visits, Consent</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Nimbusandco</h3><p>Currency, Late fee, Issued, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Lisbon</h3><p>Emergency contact, Language, Shift, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Healthcare Business Panel</h3><p>Supplier SKU, Contract until, Quality ok, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Nimbusandco</h3><p>Owner, Location, Closed, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Nimbusandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@healthcare-business-panel.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@healthcare-business-panel.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
