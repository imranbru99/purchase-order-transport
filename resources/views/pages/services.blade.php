@extends('layouts.app')
@section('title', 'Purchase Order Transport')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Oakline\'s Purchase Order Transport is the transport record: a customer, a job, a price, and the person who did the work.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Purchase Order Transport</h3><p>Purchase order number, Vendor, Lines, Lane</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Purchase Order Transport</h3><p>Account, Contact, Credit ok, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Oakline</h3><p>Money record, Payer, Issued, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Buenos Aires</h3><p>Person, Role title, Hourly rate, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Purchase Order Transport</h3><p>Supplier, Item, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Oakline</h3><p>Entry, Happened, Location, Witness</p></div></a></div>
</div></section>
@endsection
