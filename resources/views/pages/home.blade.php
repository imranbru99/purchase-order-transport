@extends('layouts.app')
@section('title', 'Oakline')
@section('meta_description', 'Oakline\'s Purchase Order Transport is the transport record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Buenos Aires · Transport</p>
<h1>Purchase Order Transport</h1>
<p>Oakline\'s Purchase Order Transport is the transport record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Oakline</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Oakline keeps</h2>
<p class="lede">These six books are the operating record for Purchase Order Transport. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Purchase Order Transport</h3><p>Purchase order number, Vendor, Lines, Lane</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Purchase Order Transport</h3><p>Account, Contact, Credit ok, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Oakline</h3><p>Money record, Payer, Issued, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Buenos Aires</h3><p>Person, Role title, Hourly rate, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Purchase Order Transport</h3><p>Supplier, Item, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Oakline</h3><p>Entry, Happened, Location, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Oakline Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@purchase-order-transport.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@purchase-order-transport.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
