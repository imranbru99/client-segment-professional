@extends('layouts.app')
@section('title', 'Marrowgate')
@section('meta_description', 'Marrowgate\'s Client Segment Professional is the professional services record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Jakarta · Professional services</p>
<h1>Client Segment Professional</h1>
<p>Marrowgate\'s Client Segment Professional is the professional services record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Marrowgate</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Marrowgate keeps</h2>
<p class="lede">These six books are the operating record for Client Segment Professional. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Client Segment Professional</h3><p>Matter, Opened, Hours, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Client Segment Professional</h3><p>Account, Contact, Reference, Window start</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Marrowgate</h3><p>Payer, Issued, Due, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Jakarta</h3><p>Role title, Shift, Phone, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Client Segment Professional</h3><p>Item, Supplier SKU, Last cost, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Marrowgate</h3><p>File reference, Cost impact, Next step, Happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Marrowgate Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@client-segment-professional.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@client-segment-professional.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
