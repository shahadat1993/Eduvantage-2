@php
  $stripeKey = config('services.stripe.key');
  $stripeConfigured = !empty($stripeKey) && str_starts_with($stripeKey, 'pk_') && !str_contains($stripeKey, 'your_');
  $showPaymentModal = auth()->check() && !$enrolled && !$course->is_free && $course->effective_price > 0;
@endphp

@if($showPaymentModal)
<div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width:480px">
    <div class="modal-content" style="border-radius:20px;border:none;overflow:hidden">
      <div class="modal-header border-0 pb-0 px-4 pt-4">
        <div>
          <h4 class="fw-bold mb-0">Complete Payment</h4>
          <p class="text-muted small mb-0">{{ $course->title }}</p>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body px-4 py-3">
        <div class="d-flex justify-content-between align-items-center p-3 rounded-3 mb-4" style="background:#f8f8ff">
          <span class="text-muted">Course Price</span>
          <span class="fw-bold" style="font-size:1.2rem">৳{{ number_format($course->effective_price) }}</span>
        </div>

        <p class="fw-semibold mb-3">Choose Payment Method</p>
        <div class="d-flex gap-2 mb-4" id="payMethodBtns">
          <button type="button" class="btn pay-method-btn" data-method="stripe" {{ !$stripeConfigured ? 'disabled' : '' }}
            style="border-radius:10px;border:2px solid #e0e0e0;background:#fff;color:#444;font-weight:600;flex:1">
            <i class="bx bxl-stripe me-1"></i> Card/Stripe
          </button>
          <button type="button" class="btn pay-method-btn" data-method="bkash"
            style="border-radius:10px;border:2px solid #e0e0e0;background:#fff;color:#444;font-weight:600;flex:1">
            🩷 bKash
          </button>
          <button type="button" class="btn pay-method-btn" data-method="nagad"
            style="border-radius:10px;border:2px solid #e0e0e0;background:#fff;color:#444;font-weight:600;flex:1">
            🟠 Nagad
          </button>
        </div>

        @if(!$stripeConfigured)
        <div class="alert alert-warning d-flex align-items-center gap-2 mb-3" style="border-radius:10px;font-size:.85rem">
          <i class="bx bx-info-circle"></i>
          <div>Card payments are temporarily unavailable. Please use bKash or Nagad below.</div>
        </div>
        @endif

        <div id="stripeForm" class="d-none">
          <div id="stripeAlert" class="alert d-none mb-3"></div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Card Number</label>
            <div id="cardNumber" class="form-control" style="padding:12px;height:auto;border-radius:10px"></div>
          </div>
          <div class="row g-2 mb-4">
            <div class="col-6">
              <label class="form-label fw-semibold small">Expiry Date</label>
              <div id="cardExpiry" class="form-control" style="padding:12px;height:auto;border-radius:10px"></div>
            </div>
            <div class="col-6">
              <label class="form-label fw-semibold small">CVC</label>
              <div id="cardCvc" class="form-control" style="padding:12px;height:auto;border-radius:10px"></div>
            </div>
          </div>
          <button id="stripePayBtn" type="button"
            class="btn btn-primary w-100 py-3 fw-bold" style="border-radius:12px;font-size:1rem">
            <span id="stripePayText"><i class="bx bx-lock me-2"></i>Pay ৳{{ number_format($course->effective_price) }} Securely</span>
            <span id="stripePayLoading" class="d-none"><i class="bx bx-loader-alt bx-spin me-2"></i>Processing...</span>
          </button>
          <p class="text-center text-muted small mt-2"><i class="bx bx-shield-alt text-success me-1"></i>SSL Encrypted · Powered by Stripe</p>
        </div>

        <div id="bkashForm" class="d-none">
          <div class="text-center p-4 rounded-3 mb-3" style="background:#fff0f6;border:2px dashed #f4145f">
            <div style="font-size:2.5rem">🩷</div>
            <h5 class="fw-bold mt-2" style="color:#f4145f">bKash Payment</h5>
            <p class="text-muted small mb-3">Send <strong>৳{{ number_format($course->effective_price) }}</strong> to the number below</p>
            <div class="fw-bold" style="font-size:1.5rem;color:#f4145f;letter-spacing:2px">01XXXXXXXXX</div>
            <span class="badge mt-1" style="background:#f4145f20;color:#f4145f">bKash Personal/Merchant</span>
          </div>
          <div id="bkashError" class="alert alert-danger d-none mb-3" style="border-radius:10px;font-size:.85rem"></div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Your bKash Number</label>
            <input type="text" id="bkashNumber" class="form-control" placeholder="01XXXXXXXXX" style="border-radius:10px">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Transaction ID</label>
            <input type="text" id="bkashTxn" class="form-control" placeholder="e.g. 8FG5J4KH2L" style="border-radius:10px">
          </div>
          <button type="button" id="bkashSubmitBtn"
            class="btn w-100 py-3 fw-bold" style="background:#f4145f;color:#fff;border-radius:12px;font-size:1rem">
            Submit bKash Payment
          </button>
        </div>

        <div id="nagadForm" class="d-none">
          <div class="text-center p-4 rounded-3 mb-3" style="background:#fff7f0;border:2px dashed #f7941d">
            <div style="font-size:2.5rem">🟠</div>
            <h5 class="fw-bold mt-2" style="color:#f7941d">Nagad Payment</h5>
            <p class="text-muted small mb-3">Send <strong>৳{{ number_format($course->effective_price) }}</strong> to the number below</p>
            <div class="fw-bold" style="font-size:1.5rem;color:#f7941d;letter-spacing:2px">01XXXXXXXXX</div>
            <span class="badge mt-1" style="background:#f7941d20;color:#f7941d">Nagad Personal/Merchant</span>
          </div>
          <div id="nagadError" class="alert alert-danger d-none mb-3" style="border-radius:10px;font-size:.85rem"></div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Your Nagad Number</label>
            <input type="text" id="nagadNumber" class="form-control" placeholder="01XXXXXXXXX" style="border-radius:10px">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Transaction ID</label>
            <input type="text" id="nagadTxn" class="form-control" placeholder="e.g. 9AH6K2MN5P" style="border-radius:10px">
          </div>
          <button type="button" id="nagadSubmitBtn"
            class="btn w-100 py-3 fw-bold" style="background:#f7941d;color:#fff;border-radius:12px;font-size:1rem">
            Submit Nagad Payment
          </button>
        </div>

      </div>
    </div>
  </div>
</div>
@endif

@push('scripts')
<script>
(function () {
  document.addEventListener('DOMContentLoaded', function () {

    var modalEl = document.getElementById('paymentModal');
    var openBtns = document.querySelectorAll('.open-payment-modal-btn');

    if (modalEl && typeof bootstrap !== 'undefined' && openBtns.length) {
      var paymentModal = new bootstrap.Modal(modalEl);
      openBtns.forEach(function (btn) {
        btn.addEventListener('click', function () { paymentModal.show(); });
      });

      var STRIPE_CONFIGURED = @json($stripeConfigured ?? false);
      var STRIPE_KEY        = @json($stripeKey ?? '');
      var stripeInstance, cardNumber, cardExpiry, cardCvc, stripeReady = false;

      function selectMethod(method, btn) {
        if (btn.disabled) return;
        ['stripeForm', 'bkashForm', 'nagadForm'].forEach(function (id) {
          var el = document.getElementById(id);
          if (el) el.classList.add('d-none');
        });
        document.querySelectorAll('.pay-method-btn').forEach(function (b) {
          b.style.borderColor = '#e0e0e0'; b.style.background = '#fff'; b.style.color = '#444';
        });
        var form = document.getElementById(method + 'Form');
        if (form) form.classList.remove('d-none');
        btn.style.borderColor = '#E8633A'; btn.style.background = '#E8633A12'; btn.style.color = '#C94F2B';

        if (method === 'stripe' && STRIPE_CONFIGURED) initStripeIfNeeded();
      }

      document.querySelectorAll('.pay-method-btn').forEach(function (btn) {
        btn.addEventListener('click', function () { selectMethod(btn.dataset.method, btn); });
      });

      var defaultBtn = STRIPE_CONFIGURED
        ? document.querySelector('.pay-method-btn[data-method="stripe"]')
        : document.querySelector('.pay-method-btn[data-method="bkash"]');
      if (defaultBtn) selectMethod(defaultBtn.dataset.method, defaultBtn);

      function initStripeIfNeeded() {
        if (stripeReady || typeof Stripe === 'undefined') return;
        try {
          stripeInstance = Stripe(STRIPE_KEY);
          var elements = stripeInstance.elements();
          var style = { base: { fontSize: '15px', color: '#15172B', '::placeholder': { color: '#A39C89' } } };
          cardNumber = elements.create('cardNumber', { style: style });
          cardExpiry = elements.create('cardExpiry', { style: style });
          cardCvc    = elements.create('cardCvc', { style: style });
          cardNumber.mount('#cardNumber');
          cardExpiry.mount('#cardExpiry');
          cardCvc.mount('#cardCvc');
          stripeReady = true;
        } catch (e) {
          console.error('Stripe init failed:', e);
          var alertBox = document.getElementById('stripeAlert');
          if (alertBox) {
            alertBox.className = 'alert alert-danger';
            alertBox.textContent = 'Card payment is currently unavailable. Please use bKash or Nagad.';
          }
        }
      }

      var stripePayBtn = document.getElementById('stripePayBtn');
      if (stripePayBtn) {
        stripePayBtn.addEventListener('click', function () {
          if (!stripeInstance || !stripeReady) return;
          var alertBox = document.getElementById('stripeAlert');
          stripePayBtn.disabled = true;
          document.getElementById('stripePayText').classList.add('d-none');
          document.getElementById('stripePayLoading').classList.remove('d-none');
          alertBox.className = 'alert d-none';

          fetch('{{ $showPaymentModal ? route("checkout.stripe", $course->slug) : "#" }}', {
            method: 'POST',
            headers: {
              'X-CSRF-TOKEN': '{{ csrf_token() }}',
              'Accept': 'application/json',
              'Content-Type': 'application/json'
            },
            body: JSON.stringify({})
          })
            .then(function (res) { return res.json(); })
            .then(function (data) {
              if (data.error) throw new Error(data.error);
              return stripeInstance.confirmCardPayment(data.client_secret, { payment_method: { card: cardNumber } });
            })
            .then(function (result) {
              if (result.error) throw new Error(result.error.message);
              window.location.href = '{{ route("payment.success") }}';
            })
            .catch(function (e) {
              alertBox.className = 'alert alert-danger';
              alertBox.textContent = e.message;
              stripePayBtn.disabled = false;
              document.getElementById('stripePayText').classList.remove('d-none');
              document.getElementById('stripePayLoading').classList.add('d-none');
            });
        });
      }

      function wireManualPayment(method) {
        var submitBtn = document.getElementById(method + 'SubmitBtn');
        if (!submitBtn) return;
        submitBtn.addEventListener('click', function () {
          var numberInput = document.getElementById(method + 'Number');
          var txnInput     = document.getElementById(method + 'Txn');
          var errorBox     = document.getElementById(method + 'Error');

          var number = numberInput.value.trim();
          var txn    = txnInput.value.trim();
          errorBox.classList.add('d-none');

          if (number.length < 11) {
            errorBox.textContent = 'Please enter a valid phone number (at least 11 digits).';
            errorBox.classList.remove('d-none');
            return;
          }
          if (txn.length < 5) {
            errorBox.textContent = 'Please enter a valid transaction ID.';
            errorBox.classList.remove('d-none');
            return;
          }

          submitBtn.disabled = true;
          submitBtn.textContent = 'Submitting...';

          var form = document.createElement('form');
          form.method = 'POST';
          form.action = '{{ $showPaymentModal ? route("checkout.manual", $course->slug) : "#" }}';
          form.innerHTML =
            '<input type="hidden" name="_token" value="{{ csrf_token() }}">' +
            '<input type="hidden" name="method" value="' + method + '">' +
            '<input type="hidden" name="number" value="' + number + '">' +
            '<input type="hidden" name="transaction_id" value="' + txn + '">';
          document.body.appendChild(form);
          form.submit();
        });
      }
      wireManualPayment('bkash');
      wireManualPayment('nagad');
    }

    // Wishlist toggle — works for ALL .wl-toggle-btn instances on the page
    // (desktop + mobile enroll cards both render one)
    document.querySelectorAll('.wl-toggle-btn').forEach(function (wishBtn) {
      if (wishBtn.dataset.wired) return;
      wishBtn.dataset.wired = '1';
      wishBtn.addEventListener('click', function () {
        var btn = this;
        fetch('/wishlist/' + btn.dataset.courseId + '/toggle', {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
          }
        })
          .then(function (r) { return r.json(); })
          .then(function (data) {
            var added = data.status === 'added';
            // Update ALL wishlist buttons on the page (desktop + mobile stay in sync)
            document.querySelectorAll('.wl-toggle-btn[data-course-id="' + btn.dataset.courseId + '"]').forEach(function (b) {
              var icon = b.querySelector('i');
              var label = b.querySelector('span');
              icon.className = added ? 'bx bxs-heart text-danger' : 'bx bx-heart';
              if (label) label.textContent = added ? 'Wishlisted' : 'Add to Wishlist';
              b.classList.toggle('active', added);
            });
            if (typeof updateWishlistBadge === 'function') {
              updateWishlistBadge(added ? 1 : -1);
            }
          });
      });
    });
  });
})();
</script>
@endpush
