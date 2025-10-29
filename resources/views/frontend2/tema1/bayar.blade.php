@extends('frontend2.tema1.create_invitation')

@section('bayar')
    <div id="paymentForm" class="hidden">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-2xl p-8 shadow-lg">
                <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">Pembayaran</h2>

                <div class="grid lg:grid-cols-2 gap-8">
                    <!-- Order Summary -->
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-6">Ringkasan Pesanan</h3>
                        <div class="bg-gray-50 rounded-lg p-6 mb-6">
                            <div class="flex justify-between items-center mb-4">
                                <span class="font-medium">Paket Premium</span>
                                <span class="font-bold text-lg">Rp 100.000</span>
                            </div>
                            <div class="text-sm text-gray-600 space-y-1">
                                <p>✓ 3 Template Premium</p>
                                <p>✓ Gallery Foto (15 foto)</p>
                                <p>✓ RSVP Form + Wishes</p>
                                <p>✓ Custom Domain</p>
                            </div>
                        </div>

                        <div class="border-t pt-4">
                            <div class="flex justify-between items-center text-lg font-bold">
                                <span>Total Pembayaran</span>
                                <span class="text-soft-pink">Rp 100.000</span>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-6">Metode Pembayaran</h3>

                        <div class="bg-yellow-100 border border-yellow-400 rounded-lg p-4 mb-6">
                            <p class="text-yellow-800 text-sm">
                                <strong>Demo:</strong> Ini adalah halaman demo pembayaran. Dalam implementasi nyata,
                                integrasi dengan payment gateway seperti Midtrans, Xendit, atau DOKU akan
                                diperlukan.
                            </p>
                        </div>

                        <div class="space-y-4">
                            <div
                                class="border border-gray-300 rounded-lg p-4 cursor-pointer hover:border-soft-pink transition-colors">
                                <div class="flex items-center">
                                    <input type="radio" name="payment" value="transfer" class="mr-3">
                                    <div class="flex-1">
                                        <div class="font-medium">Transfer Bank</div>
                                        <div class="text-sm text-gray-600">BCA, BNI, BRI, Mandiri</div>
                                    </div>
                                    <span class="text-2xl">🏦</span>
                                </div>
                            </div>

                            <div
                                class="border border-gray-300 rounded-lg p-4 cursor-pointer hover:border-soft-pink transition-colors">
                                <div class="flex items-center">
                                    <input type="radio" name="payment" value="ewallet" class="mr-3">
                                    <div class="flex-1">
                                        <div class="font-medium">E-Wallet</div>
                                        <div class="text-sm text-gray-600">GoPay, OVO, DANA, ShopeePay</div>
                                    </div>
                                    <span class="text-2xl">📱</span>
                                </div>
                            </div>

                            <div
                                class="border border-gray-300 rounded-lg p-4 cursor-pointer hover:border-soft-pink transition-colors">
                                <div class="flex items-center">
                                    <input type="radio" name="payment" value="qris" class="mr-3">
                                    <div class="flex-1">
                                        <div class="font-medium">QRIS</div>
                                        <div class="text-sm text-gray-600">Scan QR untuk bayar</div>
                                    </div>
                                    <span class="text-2xl">📲</span>
                                </div>
                            </div>
                        </div>

                        <button onclick="processPayment()"
                            class="w-full bg-gradient-to-r from-soft-pink to-soft-purple text-white py-4 rounded-lg text-lg font-semibold hover:shadow-lg transition-all mt-6">
                            Bayar Sekarang
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
