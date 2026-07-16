<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Lumina Admin') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
function inventoryModal() {
    return {

        // ==========================
        // Product Modal
        // ==========================
        show: false,
        isEdit: false,
        formAction: '',

        form: {
            name: '',
            sku: '',
            category: '',
            quantity: '',
            selling_price: '',
        },

        // ==========================
        // Stock Modals
        // ==========================
        stockInShow: false,
        stockOutShow: false,

        selectedProduct: null,

        stockIn: {
            quantity: 0,
            supplier: '',
            cost: '',
            invoice: '',
            notes: ''
        },

        stockOut: {
            quantity: 0,
            reason: '',
            customer: '',
            invoice: '',
            notes: ''
        },

        // ==========================
        // Create Product
        // ==========================
        openCreate(route) {
            this.reset();
            this.formAction = route;
            this.show = true;
            this.isEdit = false;
        },

        // ==========================
        // Edit Product
        // ==========================
        openEdit(product, route) {

            this.form = {
                name: product.name,
                sku: product.sku,
                category: product.category,
                quantity: product.quantity,
                selling_price: product.selling_price,
            };

            this.formAction = route;
            this.show = true;
            this.isEdit = true;
        },

        close() {
            this.show = false;
        },

        reset() {
            this.form = {
                name: '',
                sku: '',
                category: '',
                quantity: '',
                selling_price: '',
            };
        },

        // ==========================
        // Stock In
        // ==========================
        openStockIn(product) {

            this.selectedProduct = product;

            this.stockIn = {
                quantity: 0,
                supplier: '',
                cost: '',
                invoice: '',
                notes: ''
            };

            this.stockInShow = true;
        },

        closeStockIn() {
            this.stockInShow = false;
        },

        stockInRoute() {
            return this.selectedProduct ? '/inventory/' + this.selectedProduct.id + '/stock-in' : '#';
        },

        // ==========================
        // Stock Out
        // ==========================
        openStockOut(product) {

            this.selectedProduct = product;

            this.stockOut = {
                quantity: 0,
                reason: '',
                customer: '',
                invoice: '',
                notes: ''
            };

            this.stockOutShow = true;
        },

        closeStockOut() {
            this.stockOutShow = false;
        },

        stockOutRoute() {
            return this.selectedProduct ? '/inventory/' + this.selectedProduct.id + '/stock-out' : '#';
        }

    };
}
</script>
</head>

<body class="bg-slate-100">

<div class="flex min-h-screen flex-col lg:flex-row">

    @include('sidebar')

    <div class="flex-1 flex flex-col">

        @include('components.topbar')

        <main class="p-4 sm:p-6 lg:p-8">
            {{ $slot }}
        </main>

    </div>

</div>

</body>
</html>