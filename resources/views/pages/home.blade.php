@extends('layouts.app')
@section('title', 'Juniperline')
@section('meta_description', 'Riyadh is where Juniperline put User Roles Transport. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Riyadh · Transport</p>
<h1>User Roles Transport</h1>
<p>Riyadh is where Juniperline put User Roles Transport. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Juniperline</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Juniperline keeps</h2>
<p class="lede">These six books are the operating record for User Roles Transport. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>User Roles Transport</h3><p>Unit, Plate, Delivered, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · User Roles Transport</h3><p>Account, Contact, Credit ok, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Juniperline</h3><p>Money record, Payer, Due, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Riyadh</h3><p>Person, Role title, Phone, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · User Roles Transport</h3><p>Supplier, Item, Lead days, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Juniperline</h3><p>Entry, Happened, What happened, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Juniperline Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@user-roles-transport.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@user-roles-transport.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
