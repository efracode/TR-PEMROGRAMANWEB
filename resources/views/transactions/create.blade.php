@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">Point of Sale</h1>
            <p class="text-muted mb-0">Pilih produk, atur jumlah, lalu proses pembayaran.</p>
        </div>
        <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-clock-history me-1"></i> Riwayat Transaksi
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 mb-0 fw-bold text-primary">
                        <i class="bi bi-box-seam me-1"></i> Pilih Produk
                    </h2>
                </div>
                <div class="card-body">
                    @if($products->isEmpty())
                        <div class="alert alert-info mb-0">
                            Belum ada produk dengan stok tersedia.
                        </div>
                    @else
                        <div class="mb-3">
                            <label for="product_id" class="form-label">Produk</label>
                            <select id="product_id" class="form-select">
                                <option value="">Pilih produk...</option>
                                @foreach($products as $product)
                                    <option
                                        value="{{ $product->id }}"
                                        data-name="{{ $product->name }}"
                                        data-price="{{ $product->price }}"
                                        data-stock="{{ $product->stock }}"
                                    >
                                        {{ $product->name }} (stok: {{ $product->stock }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="qty" class="form-label">Jumlah</label>
                            <input id="qty" type="number" class="form-control" min="1" value="1">
                        </div>
                        <button id="add-to-cart" type="button" class="btn btn-primary w-100">
                            <i class="bi bi-cart-plus me-1"></i> Tambahkan ke Keranjang
                        </button>
                        <div id="cart-message" class="small text-danger mt-2" role="status" aria-live="polite"></div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <form id="checkout-form" action="{{ route('transactions.store') }}" method="POST">
                @csrf
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h2 class="h6 mb-0 fw-bold text-primary">
                            <i class="bi bi-cart3 me-1"></i> Keranjang
                        </h2>
                        <span id="cart-count" class="badge bg-secondary">0 produk</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Produk</th>
                                        <th class="text-end">Harga</th>
                                        <th class="text-center">Jumlah</th>
                                        <th class="text-end">Subtotal</th>
                                        <th class="text-end pe-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="cart-items">
                                    <tr id="empty-cart">
                                        <td colspan="5" class="text-center text-muted py-4">
                                            Keranjang masih kosong.
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <th colspan="3" class="text-end">Total</th>
                                        <th id="cart-total" class="text-end">Rp 0</th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <div id="cart-inputs"></div>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3">
                        <h2 class="h6 mb-0 fw-bold text-primary">Pembayaran</h2>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="paid" class="form-label">Uang Dibayar (Rp)</label>
                                <input
                                    id="paid"
                                    name="paid"
                                    type="number"
                                    class="form-control @error('paid') is-invalid @enderror"
                                    min="0"
                                    max="9999999999.99"
                                    step="0.01"
                                    value="{{ old('paid') }}"
                                    required
                                >
                                @error('paid')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="change-display">Kembalian</label>
                                <output id="change-display" class="form-control bg-light" for="paid">Rp 0</output>
                            </div>
                            <div class="col-12">
                                <label for="notes" class="form-label">Catatan (opsional)</label>
                                <textarea id="notes" name="notes" class="form-control" rows="2" maxlength="1000">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                        <div id="payment-message" class="small text-danger mt-3" role="status" aria-live="polite"></div>
                        <button id="checkout-button" type="submit" class="btn btn-success w-100 mt-3" disabled>
                            <i class="bi bi-cash-coin me-1"></i> Proses Transaksi
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (() => {
        const productSelect = document.getElementById('product_id');
        const quantityInput = document.getElementById('qty');
        const addButton = document.getElementById('add-to-cart');
        const checkoutForm = document.getElementById('checkout-form');
        const cartItems = document.getElementById('cart-items');
        const cartInputs = document.getElementById('cart-inputs');
        const cartCount = document.getElementById('cart-count');
        const cartTotal = document.getElementById('cart-total');
        const paidInput = document.getElementById('paid');
        const changeDisplay = document.getElementById('change-display');
        const checkoutButton = document.getElementById('checkout-button');
        const message = document.getElementById('cart-message');
        const paymentMessage = document.getElementById('payment-message');

        if (!checkoutForm) {
            return;
        }

        const cart = new Map();
        const maxTotalCents = 999999999999;
        const currency = new Intl.NumberFormat('id-ID', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        });
        const money = (cents) => `Rp ${currency.format(cents / 100)}`;
        const toCents = (value) => {
            const match = /^(\d+)(?:\.(\d{1,2}))?$/.exec(String(value));
            if (!match) {
                return Number.NaN;
            }

            const fraction = (match[2] || '').padEnd(2, '0');
            return (Number.parseInt(match[1], 10) * 100) + Number.parseInt(fraction || '0', 10);
        };
        const totalCents = () => Array.from(cart.values())
            .reduce((total, item) => total + item.priceCents * item.qty, 0);

        const updatePayment = () => {
            const total = totalCents();
            const paid = paidInput.value === '' ? 0 : toCents(paidInput.value);
            cartTotal.textContent = money(total);
            const validPayment = Number.isSafeInteger(paid) && paid >= total;
            changeDisplay.textContent = money(validPayment ? paid - total : 0);
            checkoutButton.disabled = cart.size === 0 || !validPayment;
            paymentMessage.textContent = validPayment
                ? ''
                : 'Masukkan pembayaran yang valid dan tidak kurang dari total transaksi.';
        };

        const renderCart = () => {
            cartItems.replaceChildren();
            cartInputs.replaceChildren();

            if (cart.size === 0) {
                const row = document.createElement('tr');
                const cell = document.createElement('td');
                cell.colSpan = 5;
                cell.className = 'text-center text-muted py-4';
                cell.textContent = 'Keranjang masih kosong.';
                row.appendChild(cell);
                cartItems.appendChild(row);
            } else {
                Array.from(cart.entries()).forEach(([id, item], index) => {
                    const row = document.createElement('tr');
                    const nameCell = document.createElement('td');
                    nameCell.className = 'ps-3 fw-semibold';
                    nameCell.textContent = item.name;

                    const priceCell = document.createElement('td');
                    priceCell.className = 'text-end';
                    priceCell.textContent = money(item.priceCents);

                    const quantityCell = document.createElement('td');
                    quantityCell.className = 'text-center';
                    const quantity = document.createElement('input');
                    quantity.type = 'number';
                    quantity.min = '1';
                    quantity.max = String(item.stock);
                    quantity.value = String(item.qty);
                    quantity.className = 'form-control form-control-sm mx-auto';
                    quantity.style.maxWidth = '90px';
                    quantity.setAttribute('aria-label', `Jumlah ${item.name}`);
                    quantity.addEventListener('change', () => {
                        const nextQuantity = Number.parseInt(quantity.value, 10);
                        const nextTotal = totalCents() - (item.priceCents * item.qty) + (item.priceCents * nextQuantity);
                        if (!Number.isInteger(nextQuantity) || nextQuantity < 1 || nextQuantity > item.stock) {
                            message.textContent = `Jumlah ${item.name} harus antara 1 dan ${item.stock}.`;
                            quantity.value = String(item.qty);
                            return;
                        }
                        if (nextTotal > maxTotalCents) {
                            message.textContent = 'Total transaksi melebihi batas maksimum.';
                            quantity.value = String(item.qty);
                            return;
                        }
                        item.qty = nextQuantity;
                        message.textContent = '';
                        renderCart();
                    });
                    quantityCell.appendChild(quantity);

                    const subtotalCell = document.createElement('td');
                    subtotalCell.className = 'text-end';
                    subtotalCell.textContent = money(item.priceCents * item.qty);

                    const actionCell = document.createElement('td');
                    actionCell.className = 'text-end pe-3';
                    const removeButton = document.createElement('button');
                    removeButton.type = 'button';
                    removeButton.className = 'btn btn-sm btn-outline-danger';
                    removeButton.textContent = 'Hapus';
                    removeButton.setAttribute('aria-label', `Hapus ${item.name} dari keranjang`);
                    removeButton.addEventListener('click', () => {
                        cart.delete(id);
                        message.textContent = '';
                        renderCart();
                    });
                    actionCell.appendChild(removeButton);

                    row.append(nameCell, priceCell, quantityCell, subtotalCell, actionCell);
                    cartItems.appendChild(row);

                    [['product_id', id], ['qty', item.qty]].forEach(([key, value]) => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = `items[${index}][${key}]`;
                        input.value = String(value);
                        cartInputs.appendChild(input);
                    });
                });
            }

            cartCount.textContent = `${cart.size} produk`;
            updatePayment();
        };

        if (productSelect && quantityInput && addButton) {
            addButton.addEventListener('click', () => {
                const option = productSelect.selectedOptions[0];
                const quantity = Number.parseInt(quantityInput.value, 10);
                message.textContent = '';

                if (!option || !option.value) {
                    message.textContent = 'Pilih produk terlebih dahulu.';
                    return;
                }

                const stock = Number.parseInt(option.dataset.stock, 10);
                if (!Number.isInteger(quantity) || quantity < 1 || quantity > stock) {
                    message.textContent = `Jumlah harus antara 1 dan ${stock}.`;
                    return;
                }

                const id = option.value;
                const item = cart.get(id) || {
                    name: option.dataset.name,
                    priceCents: toCents(option.dataset.price),
                    stock,
                    qty: 0,
                };

                if (item.qty + quantity > stock) {
                    message.textContent = `Stok ${item.name} yang tersedia hanya ${stock}.`;
                    return;
                }

                if (totalCents() + (item.priceCents * quantity) > maxTotalCents) {
                    message.textContent = 'Total transaksi melebihi batas maksimum.';
                    return;
                }

                item.qty += quantity;
                cart.set(id, item);
                quantityInput.value = '1';
                renderCart();
            });
        }

        paidInput.addEventListener('input', updatePayment);
        checkoutForm.addEventListener('submit', (event) => {
            updatePayment();
            const paid = paidInput.value === '' ? 0 : toCents(paidInput.value);
            if (cart.size === 0 || !Number.isSafeInteger(paid) || paid < totalCents()) {
                event.preventDefault();
                paymentMessage.textContent = cart.size === 0
                    ? 'Tambahkan minimal satu produk ke keranjang.'
                    : 'Uang dibayar belum mencukupi total transaksi.';
            }
        });

        renderCart();
    })();
</script>
@endsection
