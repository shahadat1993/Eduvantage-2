@extends('frontend.layouts.app')
@section('title','Checkout')
@section('content')
<div class="page-hero"><div class="container">
  <div class="eyebrow mb-2"><span class="ln"></span>Secure checkout</div>
  <h2 class="font-display fw-normal mb-0" style="font-weight:600">Checkout</h2>
</div></div>
<div class="container py-5">
  <div class="row g-4 justify-content-center">
    <div class="col-lg-7">
      <div class="card border" style="border-radius:14px;border-color:var(--line)!important">
        <div class="card-body p-4">
          <h5 class="font-display fw-normal mb-4" style="font-weight:600">Order summary</h5>
          <div class="d-flex align-items-center gap-3 mb-4 p-3 rounded-3" style="background:var(--paper-dim)">
            <img src="{{ $course->thumbnail_url }}" class="rounded-2" width="80" height="56" style="object-fit:cover">
            <div>
              <div class="fw-semibold text-ink">{{ $course->title }}</div>
              <small class="text-soft">{{ $course->instructor?->name }}</small>
            </div>
            <div class="ms-auto fw-bold fs-5 font-display text-terracotta">৳{{ number_format($course->effective_price) }}</div>
          </div>
          <hr style="border-color:var(--line)">
          <!-- Stripe Payment Form -->
          <h5 class="font-display fw-normal mb-3" style="font-weight:600"><i class="bx bxl-stripe text-terracotta me-2"></i>Pay with Card</h5>
          <div id="stripeMessage" class="alert d-none"></div>
          <div class="mb-3">
            <label class="form-label small fw-medium text-ink">Card Number</label>
            <div id="cardNumber" class="form-control" style="padding:12px;height:auto;border-radius:10px"></div>
          </div>
          <div class="row g-3 mb-4">
            <div class="col-6"><label class="form-label small fw-medium text-ink">Expiry</label><div id="cardExpiry" class="form-control" style="padding:12px;height:auto;border-radius:10px"></div></div>
            <div class="col-6"><label class="form-label small fw-medium text-ink">CVC</label><div id="cardCvc" class="form-control" style="padding:12px;height:auto;border-radius:10px"></div></div>
          </div>
          <button id="payBtn" class="btn btn-primary w-100 py-3 fw-bold" style="border-radius:12px;font-size:1rem">
            <span id="payBtnText"><i class="bx bx-lock me-2"></i>Pay ৳{{ number_format($course->effective_price) }} Securely</span>
            <span id="payBtnLoading" class="d-none"><i class="bx bx-loader-alt bx-spin me-2"></i>Processing...</span>
          </button>
          <p class="text-soft text-center small mt-3"><i class="bx bx-shield-alt text-teal me-1"></i>Secured by Stripe. Your payment info is safe.</p>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/stripe-js/1.0.0/stripe.min.css">
@endpush
@push('scripts')
<script src="https://js.stripe.com/v3/"></script>
<script>
const stripe = Stripe('{{ config("services.stripe.key") }}');
const elements = stripe.elements();
const style = { base:{fontSize:'16px',color:'#15172B','::placeholder':{color:'#A39C89'}} };
const cardNumber = elements.create('cardNumber',{style});
const cardExpiry = elements.create('cardExpiry',{style});
const cardCvc    = elements.create('cardCvc',{style});
cardNumber.mount('#cardNumber'); cardExpiry.mount('#cardExpiry'); cardCvc.mount('#cardCvc');

document.getElementById('payBtn').addEventListener('click', async function(){
  this.disabled=true;
  document.getElementById('payBtnText').classList.add('d-none');
  document.getElementById('payBtnLoading').classList.remove('d-none');
  const msg = document.getElementById('stripeMessage');
  msg.className='alert d-none';
  try {
    const res = await fetch('{{ route("checkout.stripe",$course->slug) }}', {
      method:'POST', headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json','Content-Type':'application/json'},body:JSON.stringify({})
    });
    const data = await res.json();
    if(data.error){ throw new Error(data.error); }
    const {error} = await stripe.confirmCardPayment(data.client_secret, {payment_method:{card:cardNumber}});
    if(error){ throw new Error(error.message); }
    window.location.href='{{ route("payment.success") }}';
  } catch(e) {
    msg.className='alert alert-danger'; msg.textContent=e.message;
    this.disabled=false;
    document.getElementById('payBtnText').classList.remove('d-none');
    document.getElementById('payBtnLoading').classList.add('d-none');
  }
});
</script>
@endpush
