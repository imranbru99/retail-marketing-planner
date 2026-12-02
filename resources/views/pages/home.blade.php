@extends('layouts.app')
@section('title', 'Marrowlane')
@section('meta_description', 'Marrowlane\'s Retail Marketing Planner is the retail record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Singapore · Retail</p>
<h1>Retail Marketing Planner</h1>
<p>Marrowlane\'s Retail Marketing Planner is the retail record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Marrowlane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Marrowlane keeps</h2>
<p class="lede">These six books are the operating record for Retail Marketing Planner. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Retail Marketing Planner</h3><p>Counter, SKU, Aisle, Sold on</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Retail Marketing Planner</h3><p>Shopper, Loyalty code, Visits, Preferred aisle</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Marrowlane</h3><p>Money record, Payer, Method, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Singapore</h3><p>Person, Shift, Hourly rate, Phone</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Retail Marketing Planner</h3><p>Supplier, Supplier SKU, Pack quantity, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Marrowlane</h3><p>Entry, Time, Location, Closed</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Marrowlane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@retail-marketing-planner.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@retail-marketing-planner.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
