@extends('layouts.app')
@section('title', 'Keeldock')
@section('meta_description', 'Open Keeldock when the desk in Sao Paulo needs Pet Shop Manager handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Sao Paulo · Local business</p>
<h1>Pet Shop Manager</h1>
<p>Open Keeldock when the desk in Sao Paulo needs Pet Shop Manager handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Keeldock</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Keeldock keeps</h2>
<p class="lede">These six books are the operating record for Pet Shop Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Pet Shop Manager</h3><p>Job title, Booked for, Quantity, Amount</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Pet Shop Manager</h3><p>Account, Contact, Quantity, Window start</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Keeldock</h3><p>Reference, Receipt sent, Currency, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sao Paulo</h3><p>Phone, Skill, Overtime ok, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Pet Shop Manager</h3><p>Ships from, Pack quantity, Lead days, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Keeldock</h3><p>Owner, Closed, What happened, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Keeldock Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@pet-shop-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@pet-shop-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
