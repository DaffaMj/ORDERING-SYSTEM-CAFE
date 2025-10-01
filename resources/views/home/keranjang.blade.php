@extends('home.templates.index')
@section('page-content')
<style>
    /* Cart Page Styles - Light Theme */
    .cart-container {
        background-color: #f8f9fa; /* Light background */
        color: #333; /* Darker text for readability */
        padding: 30px 0;
        min-height: 100vh;
    }

    .cart-header {
        font-size: 2rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 30px;
        position: relative;
        display: inline-block;
    }

    .cart-header::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 0;
        width: 50px;
        height: 3px;
        background: #C19A6B; /* Main color */
        border-radius: 3px;
    }

    .cart-section {
        margin-bottom: 40px;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid #ddd;
        display: flex;
        align-items: center;
    }

    .section-title i {
        margin-right: 10px;
        color: #C19A6B; /* Main color */
    }

    .cart-card {
        background: #fff; /* White card background */
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        margin-bottom: 20px;
        border: 1px solid #eee;
        transition: all 0.3s ease;
    }

    .cart-card:hover {
        border-color: #C19A6B; /* Main color */
        transform: translateY(-5px);
    }

    .cart-item {
        display: flex;
        padding: 20px;
    }

    .cart-item-image {
        width: 100px;
        height: 100px;
        border-radius: 12px;
        overflow: hidden;
        flex-shrink: 0;
        margin-right: 20px;
    }

    .cart-item-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .cart-item-details {
        flex-grow: 1;
    }

    .cart-item-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }

    .cart-item-variant {
        display: inline-block;
        background-color: rgba(193, 154, 107, 0.1);
        color: #C19A6B; /* Main color */
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        margin-bottom: 10px;
        border: 1px solid rgba(193, 154, 107, 0.2);
    }

    .cart-item-price {
        font-size: 1rem;
        color: #C19A6B; /* Main color */
        font-weight: 600;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
    }

    .cart-item-price i {
        margin-right: 6px;
    }
     .item-total{
        color: #555;
    }

    .cart-item-actions {
        display: flex;
        align-items: center;
    }

    /* Updated Quantity Controls */
    .quantity-control {
        display: flex;
        align-items: center;
        margin-right: 15px;
        background-color: #f1f1f1;
        border-radius: 12px;
        padding: 4px;
    }

    .quantity-btn {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background-color: transparent;
        color: #555;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
    }

    .quantity-btn:hover {
        background-color: #C19A6B; /* Main color */
        color: #fff;
    }

    .quantity-input {
        width: 40px;
        text-align: center;
        background-color: transparent;
        color: #333;
        border: none;
        padding: 5px;
        margin: 0 4px;
        font-weight: 600;
    }

    .quantity-input:focus {
        outline: none;
        background-color: rgba(193, 154, 107, 0.1);
    }

    /* Updated Remove Button Styles */
    .remove-btn {
        background: none;
        color: #dc3545;
        border: none;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
    }

    .remove-btn:hover {
        background-color: rgba(220, 53, 69, 0.1);
    }

    .remove-btn i {
        margin-right: 5px;
    }

    /* Table Reservation */
    .reservation-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        background-color: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        border: 1px solid #eee;
    }

    .reservation-table thead {
        background-color: #f8f9fa;
    }

    .reservation-table th {
        padding: 15px;
        text-align: left;
        font-weight: 600;
        color: #555;
        border-bottom: 1px solid #ddd;
    }

    .reservation-table td {
        padding: 15px;
        border-bottom: 1px solid #eee;
        color: #333;
    }

    .reservation-table tr:last-child td {
        border-bottom: none;
    }

    /* Summary Card */
    .summary-card {
        background: #fff;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        border: 1px solid #eee;
        position: sticky;
        top: 20px;
    }

    .summary-title {
        font-size: 1.3rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
    }

    .summary-title i {
        margin-right: 10px;
        color: #C19A6B; /* Main color */
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid #eee;
    }

    .summary-row:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .summary-label {
        color: #6c757d;
        font-weight: 500;
    }

    .summary-value {
        color: #333;
        font-weight: 600;
    }

    .summary-total {
        font-size: 1.2rem;
        color: #C19A6B; /* Main color */
    }

    .checkout-btn {
        width: 100%;
        padding: 12px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        margin-top: 20px;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #C19A6B; /* Main color */
        border-color: #C19A6B;
        color: #fff;
    }
    .checkout-btn:hover {
        background-color: #a98458; /* Darker shade of main color */
        border-color: #a98458;
        color: #fff;
    }


    .checkout-btn i {
        margin-right: 8px;
    }

    .continue-btn {
        width: 100%;
        padding: 12px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        margin-top: 15px;
        background-color: #e9ecef;
        border: 1px solid #dee2e6;
        color: #333;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .continue-btn:hover {
        background-color: #dee2e6;
        transform: translateY(-2px);
    }

    .continue-btn i {
        margin-right: 8px;
    }

    /* Empty State */
    .empty-cart {
        text-align: center;
        padding: 50px 0;
    }

    .empty-icon {
        font-size: 3rem;
        color: #ddd;
        margin-bottom: 20px;
    }

    .empty-title {
        font-size: 1.5rem;
        color: #333;
        margin-bottom: 15px;
    }

    .empty-text {
        color: #6c757d;
        margin-bottom: 30px;
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
    }
     .empty-cart .btn-primary {
        background-color: #C19A6B;
        border-color: #C19A6B;
    }
     .empty-cart .btn-primary:hover {
        background-color: #a98458;
        border-color: #a98458;
    }


    /* Responsive */
    @media (max-width: 767px) {
        .cart-item {
            flex-direction: column;
        }

        .cart-item-image {
            width: 100%;
            height: 150px;
            margin-right: 0;
            margin-bottom: 15px;
        }

        .reservation-table {
            display: block;
            overflow-x: auto;
        }
    }
</style>

<div class="cart-container">
    <div class="container">
        <h1 class="cart-header">Your Cart</h1>

        <div class="row">
            <div class="col-lg-8">
                @if (!empty($keranjang['makanan']))
                    <div class="cart-section">
                        <h3 class="section-title"><i class="fas fa-utensils"></i> Food Items</h3>

                        @foreach ($keranjang['makanan'] as $key => $item)
                            @if(is_array($item))
                                @php
                                    $produk = DB::table('produk')->where('idproduk', $item['idproduk'])->first();
                                    $namaProduk = $produk->namaproduk ?? '';
                                    $namaVarian = $item['namaprodukjenis'] ?? '';
                                    $harga = $item['hargaproduk'];
                                    $jumlah = $item['jumlah'];
                                    $totalharga = $harga * $jumlah;
                                @endphp

                                <div class="cart-card" id="cart-item-{{ $key }}">
                                    <div class="cart-item">
                                        <div class="cart-item-image">
                                            <img src="{{ asset('foto/' . $produk->fotoproduk) }}" alt="{{ $namaProduk }}">
                                        </div>
                                        <div class="cart-item-details">
                                            <h4 class="cart-item-title">{{ $namaProduk }}</h4>
                                            @if($namaVarian)
                                                <span class="cart-item-variant">{{ $namaVarian }}</span>
                                            @endif
                                            <div class="cart-item-price">
                                                <i class="fas fa-tag"></i> {{ rupiah($harga) }} &times; {{ $jumlah }} = &nbsp; <span class="item-total">{{ rupiah($totalharga) }}</span>
                                            </div>
                                            <div class="cart-item-actions">
                                                <div class="quantity-control">
                                                    <button class="quantity-btn minus-btn" data-id="{{ $key }}">
                                                        <i class="fas fa-minus"></i>
                                                    </button>
                                                    <input type="number" class="quantity-input" value="{{ $jumlah }}" min="1" data-id="{{ $key }}" data-price="{{ $harga }}">
                                                    <button class="quantity-btn plus-btn" data-id="{{ $key }}">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </div>
                                                <button class="remove-btn" data-id="{{ $key }}">
                                                    <i class="fas fa-trash-alt"></i> Remove
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif

                @if (!empty($keranjang['meja']))
                    <div class="cart-section">
                        <h3 class="section-title"><i class="fas fa-chair"></i> Table Reservation</h3>

                        <div class="d-flex justify-content-end mb-3">
                            <a href="{{ url('home/hapuskeranjangmeja') }}" class="remove-btn">
                                <i class="fas fa-trash-alt"></i> Clear All
                            </a>
                        </div>

                        <table class="reservation-table">
                            <thead>
                                <tr>
                                    <th>Table</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Price</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($keranjang['meja'] as $key => $detail)
                                    @php
                                        $meja = DB::table('meja')
                                            ->where('idmeja', $detail['idmeja'])
                                            ->first();
                                    @endphp
                                    <tr id="table-item-{{ $key }}">
                                        <td>{{ $meja->nomeja }}</td>
                                        <td>{{ tanggal($detail['tanggal']) }}</td>
                                        <td>{{ $detail['jam'] }}</td>
                                        <td class="table-price">{{ rupiah($meja->hargameja) }}</td>
                                        <td>
                                            <button class="remove-btn remove-table-btn" data-id="{{ $key }}">
                                                <i class="fas fa-trash-alt"></i> Remove
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                @if (empty($keranjang['makanan']) && empty($keranjang['meja']))
                    <div class="empty-cart">
                        <div class="empty-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <h3 class="empty-title">Your cart is empty</h3>
                        <p class="empty-text">Looks like you haven't added any items to your cart yet. Start shopping to fill it with delicious food!</p>
                        <a href="{{ url('home/produk') }}" class="btn btn-primary" style="padding: 12px 30px;">
                            <i class="fas fa-utensils"></i> Start Ordering
                        </a>
                    </div>
                @endif
            </div>

            @if (!empty($keranjang['makanan']) || !empty($keranjang['meja']))
            <div class="col-lg-4">
                <div class="summary-card">
                    <h3 class="summary-title"><i class="fas fa-receipt"></i> Order Summary</h3>

                    @if (!empty($keranjang['makanan']))
                    <div class="summary-row">
                        <span class="summary-label">Food Items</span>
                        <span class="summary-value" id="food-subtotal">{{ rupiah(calculateFoodSubtotal($keranjang['makanan'])) }}</span>
                    </div>
                    @endif

                    @if (!empty($keranjang['meja']))
                    <div class="summary-row">
                        <span class="summary-label">Table Reservation</span>
                        <span class="summary-value" id="table-subtotal">{{ rupiah(calculateTableSubtotal($keranjang['meja'])) }}</span>
                    </div>
                    @endif

                    <div class="summary-row">
                        <span class="summary-label">Subtotal</span>
                        <span class="summary-value" id="subtotal">{{ rupiah(calculateTotalSubtotal($keranjang)) }}</span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">Total</span>
                        <span class="summary-value summary-total" id="total">{{ rupiah(calculateTotalSubtotal($keranjang)) }}</span>
                    </div>

                    <a href="{{ url('home/checkout') }}" class="btn btn-primary checkout-btn">
                        <i class="fas fa-credit-card"></i> Proceed to Checkout
                    </a>

                    <a href="{{ url('home/produk') }}" class="continue-btn">
                        <i class="fas fa-arrow-left"></i> Continue Shopping
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@php
    function calculateFoodSubtotal($foodItems) {
        $subtotal = 0;
        foreach ($foodItems as $item) {
            if (is_array($item)) {
                $subtotal += $item['hargaproduk'] * $item['jumlah'];
            }
        }
        return $subtotal;
    }

    function calculateTableSubtotal($tableItems) {
        $subtotal = 0;
        foreach ($tableItems as $detail) {
            $meja = DB::table('meja')->where('idmeja', $detail['idmeja'])->first();
            if ($meja) {
                $subtotal += $meja->hargameja;
            }
        }
        return $subtotal;
    }

    function calculateTotalSubtotal($keranjang) {
        $total = 0;

        if (!empty($keranjang['makanan'])) {
            $total += calculateFoodSubtotal($keranjang['makanan']);
        }

        if (!empty($keranjang['meja'])) {
            $total += calculateTableSubtotal($keranjang['meja']);
        }

        return $total;
    }
@endphp

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        // Function to update cart totals
        function updateCartTotals() {
            let foodSubtotal = 0;

            // Calculate food items subtotal
            $('.quantity-input').each(function() {
                const price = parseFloat($(this).data('price'));
                const quantity = parseInt($(this).val());
                if (!isNaN(price) && !isNaN(quantity)) {
                    foodSubtotal += price * quantity;
                }
            });

            // Calculate table reservation subtotal
            let tableSubtotal = 0;
            $('.table-price').each(function() {
                const priceText = $(this).text().replace(/[^\d]/g, '');
                 if (priceText) {
                    tableSubtotal += parseFloat(priceText);
                 }
            });

            const total = foodSubtotal + tableSubtotal;

            // Update the display
            if ($('#food-subtotal').length) {
                if (foodSubtotal > 0) {
                     $('#food-subtotal').text(formatCurrency(foodSubtotal));
                } else {
                     $('.summary-row:has(#food-subtotal)').remove();
                }
            }
            
            if ($('#table-subtotal').length) {
                if (tableSubtotal > 0) {
                    $('#table-subtotal').text(formatCurrency(tableSubtotal));
                } else {
                    $('.summary-row:has(#table-subtotal)').remove();
                }
            }


            $('#subtotal').text(formatCurrency(total));
            $('#total').text(formatCurrency(total));

            // If cart is empty, reload the page to show the empty cart message
            if (foodSubtotal === 0 && tableSubtotal === 0) {
                setTimeout(() => {
                    location.reload();
                }, 500);
            }
        }

        // Format currency
        function formatCurrency(amount) {
            return 'Rp ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        // Update item total when quantity changes
        function updateItemTotal(id, quantity) {
            const price = parseFloat($(`input.quantity-input[data-id="${id}"]`).data('price'));
            const total = price * quantity;
            $(`#cart-item-${id} .item-total`).text(formatCurrency(total));
            updateCartTotals(); // Update totals after quantity change
        }

        // Quantity controls
        $(document).on('click', '.minus-btn', function() {
            const id = $(this).data('id');
            const input = $(`input.quantity-input[data-id="${id}"]`);
            let currentVal = parseInt(input.val());
            if (currentVal > 1) {
                input.val(currentVal - 1);
                updateItemTotal(id, currentVal - 1);
                updateCartItem(id, currentVal - 1);
            }
        });

        $(document).on('click', '.plus-btn', function() {
            const id = $(this).data('id');
            const input = $(`input.quantity-input[data-id="${id}"]`);
            let currentVal = parseInt(input.val());
            input.val(currentVal + 1);
            updateItemTotal(id, currentVal + 1);
            updateCartItem(id, currentVal + 1);
        });

        $(document).on('change', '.quantity-input', function() {
            const id = $(this).data('id');
            let newVal = parseInt($(this).val());
            if (isNaN(newVal) || newVal < 1) {
                newVal = 1;
                $(this).val(1);
            }
            updateItemTotal(id, newVal);
            updateCartItem(id, newVal);
        });

        // Update cart item via AJAX
        function updateCartItem(id, quantity) {
            $.ajax({
                url: '{{ url("home/updatekeranjang") }}',
                method: 'POST',
                data: {
                    idproduk: id,
                    jumlah: quantity,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        // Visual feedback
                        const itemCard = $(`#cart-item-${id}`);
                        itemCard.css('border-color', '#C19A6B');
                        setTimeout(() => {
                            itemCard.css('border-color', '#eee');
                        }, 500);
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to update item quantity'
                    });
                }
            });
        }

        // Remove item
        $(document).on('click', '.remove-btn', function(e) {
            e.preventDefault();
            const id = $(this).data('id');
            // This is a general remove button, so we need a way to distinguish
            // This button handles both single food items and single table reservations.
            // A separate 'Clear All' link handles all table reservations.
            const isTable = $(this).hasClass('remove-table-btn'); 

            Swal.fire({
                title: 'Remove Item',
                text: 'Are you sure you want to remove this item from your cart?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#C19A6B',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, remove',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // The 'Clear All' button has its own href, so it won't trigger this AJAX.
                    // This logic is for single item removal.
                    const url = isTable ? '{{ url("home/hapuskeranjangmeja") }}' + '/' + id : '{{ url("home/hapuskeranjang") }}';
                    const data = {
                         '_token': '{{ csrf_token() }}'
                    };
                     if (!isTable) {
                        data.idproduk = id;
                    }

                    $.ajax({
                        url: url,
                        method: 'POST', // Laravel requires POST for this kind of action often
                        data: data,
                        success: function(response) {
                            if (response.success) {
                                const itemElement = isTable ? $(`#table-item-${id}`) : $(`#cart-item-${id}`);

                                itemElement.fadeOut(300, function() {
                                    $(this).remove();
                                    updateCartTotals();

                                    // Show success notification
                                    const Toast = Swal.mixin({
                                        toast: true,
                                        position: 'top-end',
                                        showConfirmButton: false,
                                        timer: 2000,
                                        timerProgressBar: true,
                                    });

                                    Toast.fire({
                                        icon: 'success',
                                        title: 'Item removed'
                                    });
                                });
                            }
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Failed to remove item'
                            });
                        }
                    });
                }
            });
        });

        // Initialize totals on page load
        updateCartTotals();
    });
</script>
@endsection