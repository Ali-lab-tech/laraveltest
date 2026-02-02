<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Form</title>
</head>
<body>
    <h1>Pay with Stripe</h1>
    <form action="{{ route('payment.process') }}" method="POST" id="payment-form">
        @csrf
        <div>
            <label for="amount">Amount</label>
            <input type="number" name="amount" id="amount" value="10" required>
        </div>

        <div>
            <label for="currency">Currency</label>
            <select name="currency" id="currency">
                <option value="USD">USD</option>
                <option value="EUR">EUR</option>
            </select>
        </div>

        <div>
            <label for="card-element">Credit or Debit Card</label>
            <div id="card-element">
                <!-- A Stripe Element will be inserted here. -->
            </div>
            <div id="card-errors" role="alert"></div>
        </div>

        <button>Submit Payment</button>
    </form>

    <!-- Include Stripe.js -->
    <script src="https://js.stripe.com/v3/"></script>
    <script>
        var stripe = Stripe('pk_test_51Sp28VCK0wc7pMAXrjI7NJPaHMJw6Ulx6E5Zryrd1b97lzSc5hHbImy7IoGAAsqmiLEKE1xzRxVAj8wadexk9tnE00b6KN9rLv');  // Use your Stripe public key
        var elements = stripe.elements();
        var card = elements.create('card');
        card.mount('#card-element');

        var form = document.getElementById('payment-form');
        form.addEventListener('submit', function(event) {
            event.preventDefault();

            stripe.createToken(card).then(function(result) {
                if (result.error) {
                    // Show error to the user
                    document.getElementById('card-errors').textContent = result.error.message;
                } else {
                    // Send the token to your server
                    var form = document.getElementById('payment-form');
                    var hiddenInput = document.createElement('input');
                    hiddenInput.setAttribute('type', 'hidden');
                    hiddenInput.setAttribute('name', 'stripeToken');
                    hiddenInput.setAttribute('value', result.token.id);
                    form.appendChild(hiddenInput);
                    form.submit();
                }
            });
        });
    </script>
</body>
</html>
