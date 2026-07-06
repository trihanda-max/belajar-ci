<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<style>
.checkout-card {
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 24px;
    height: 100%;
}
.checkout-card h5 {
    border-bottom: 2px solid #f1f3f5;
    padding-bottom: 12px;
    margin-bottom: 20px;
}
.table-ringkasan td {
    padding: 10px 8px;
    vertical-align: middle;
}
.table-ringkasan .text-end {
    text-align: right;
}
.table-ringkasan tr.border-top td {
    border-top: 2px solid #dee2e6;
}
</style>

<?= form_open('buy', 'class="row g-3"') ?>

<?= form_hidden('username', session()->get('username')) ?>
<input type="hidden" name="total_harga" id="total_harga" value="">

<div class="row">
    <div class="col-lg-6">
        <div class="checkout-card">
            <h5>Detail Pesanan</h5>
            <div class="col-12 mb-3">
                <?= form_label('Nama', 'nama', ['class' => 'form-label']) ?>
                <?= form_input([
                    'name'     => 'nama',
                    'id'       => 'nama',
                    'class'    => 'form-control',
                    'value'    => session()->get('username'),
                    'readonly' => true]) ?>
            </div>
            <div class="col-12 mb-3">
                <?= form_label('Alamat', 'alamat', ['class' => 'form-label']) ?>
                <?= form_input([
                    'name'  => 'alamat',
                    'id'    => 'alamat',
                    'class' => 'form-control']) ?>
            </div>
            <div class="col-12 mb-3">
                <?= form_label('Kelurahan', 'kelurahan', ['class' => 'form-label']) ?>
                <?= form_dropdown('kelurahan', [], '', ['id' => 'kelurahan', 'class' => 'form-control']) ?>
            </div>
            <div class="col-12 mb-3">
                <?= form_label('Layanan', 'layanan', ['class' => 'form-label']) ?>
                <?= form_dropdown('layanan', [], '', ['id' => 'layanan', 'class' => 'form-control']) ?>
            </div>
            <div class="col-12 mb-3">
                <?= form_label('Ongkir', 'ongkir', ['class' => 'form-label']) ?>
                <?= form_input([
                    'name'     => 'ongkir',
                    'id'       => 'ongkir',
                    'class'    => 'form-control',
                    'readonly' => true]) ?>
            </div>
            <div class="col-12 mb-3">
                <?= form_label('Kode Kupon', 'kupon_code', ['class' => 'form-label']) ?>
                <?= form_input([
                    'name'        => 'kupon_code',
                    'id'          => 'kupon_code',
                    'class'       => 'form-control',
                    'placeholder' => 'Masukkan kode kupon (opsional)']) ?>
                <small class="text-muted">Tersedia: HEMAT (15%), SUPER (20%)</small>
                <div id="kuponStatus" class="mt-1"></div>
            </div>
            <div class="col-12 mt-3">
                <?= form_submit('submit', 'Buat Pesanan', ['class' => 'btn btn-primary w-100']) ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="checkout-card">
            <h5>Ringkasan Pesanan</h5>
            <table class="table table-ringkasan mb-0">
                <thead>
                    <tr>
                        <th scope="col">Nama</th>
                        <th scope="col">Harga</th>
                        <th scope="col">Jumlah</th>
                        <th scope="col" class="text-end">Sub Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (!empty($items)) :
                        foreach ($items as $index => $item) :
                    ?>
                            <tr>
                                <td><?= $item['name'] ?></td>
                                <td><?= number_to_currency($item['price'], 'IDR') ?></td>
                                <td><?= $item['qty'] ?></td>
                                <td class="text-end"><?= number_to_currency($item['price'] * $item['qty'], 'IDR') ?></td>
                            </tr>
                    <?php
                        endforeach;
                    endif;
                    ?>
                    <tr class="border-top">
                        <td colspan="3">Subtotal</td>
                        <td class="text-end"><?= number_to_currency($total, 'IDR') ?></td>
                    </tr>

                    <tr>
                        <td colspan="3" class="text-danger">Diskon Kupon</td>
                        <td class="text-end text-danger">-<span id="diskonKuponText"><?= number_to_currency(0, 'IDR') ?></span></td>
                    </tr>

                    <tr>
                        <td colspan="3">Biaya Admin</td>
                        <td class="text-end"><span id="biayaAdminText"><?= number_to_currency($biayaAdmin, 'IDR') ?></span></td>
                    </tr>

                    <tr>
                        <td colspan="3" class="text-success">Cashback</td>
                        <td class="text-end text-success"><span id="cashbackText"><?= number_to_currency($cashback, 'IDR') ?></span></td>
                    </tr>

                    <tr class="border-top">
                        <td colspan="3"><strong>Subtotal (+Admin -Kupon)</strong></td>
                        <td class="text-end"><strong><span id="subtotalAkhirText"></span></strong></td>
                    </tr>

                    <tr class="border-top">
                        <td colspan="3"><strong>Grand Total (incl. Ongkir)</strong></td>
                        <td class="text-end"><strong><span id="total"></span></strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= form_close() ?>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
$(document).ready(function() {
    let ongkir = 0;
    const subtotal = <?= $total ?>;
    const biayaAdmin = <?= $biayaAdmin ?>;
    const daftarKupon = { 'HEMAT': 0.15, 'SUPER': 0.20 };

    function formatRupiah(angka) {
        return 'IDR ' + Math.round(angka).toLocaleString('id-ID');
    }

    function hitungTotal() {
        const kode = $('#kupon_code').val().trim().toUpperCase();
        const persenDiskon = daftarKupon[kode] || 0;
        const diskonKupon = Math.round(subtotal * persenDiskon);
        const cashback = subtotal > 10000000 ? Math.round(subtotal * 0.02) : 0;

        const subtotalAkhir = subtotal - diskonKupon + biayaAdmin;
        const grandTotal = subtotalAkhir + ongkir;

        $('#diskonKuponText').text(formatRupiah(diskonKupon).replace('IDR ', ''));
        $('#cashbackText').text(formatRupiah(cashback));
        $('#subtotalAkhirText').text(formatRupiah(subtotalAkhir));
        $('#total').text(formatRupiah(grandTotal));
        $('#ongkir').val(ongkir);
        $('#total_harga').val(grandTotal);

        const statusEl = $('#kuponStatus');
        if (kode === '') {
            statusEl.html('');
        } else if (persenDiskon > 0) {
            statusEl.html('<small class="text-success">Kupon valid, diskon ' + (persenDiskon * 100) + '%</small>');
        } else {
            statusEl.html('<small class="text-danger">Kode kupon tidak valid</small>');
        }
    }

    hitungTotal();

    $('#kupon_code').on('input', hitungTotal);

    $('#kelurahan').select2({
        placeholder: 'Cari daerah tujuan',
        minimumInputLength: 3,
        ajax: {
            url: '<?= site_url('ajax/destinations') ?>',
            dataType: 'json',
            delay: 300,
            data: function(params) {
                return {
                    q: params.term
                };
            },
            processResults: function(data) {
                return data;
            },
            cache: true
        }
    });

    $("#kelurahan").on('select2:select', function () {
        let id_kelurahan = $(this).val();

        $("#layanan").empty();
        ongkir = 0;
        hitungTotal();

        $.ajax({
            url: "<?= site_url('ajax/costs') ?>",
            dataType: "json",
            data: {
                destination: id_kelurahan
            },
            success: function (data) {
                data.results.forEach(function (item) {
                    $("#layanan").append(
                        $('<option>', {
                            value: item.cost,
                            text: `${item.description} (${item.service}) : estimasi ${item.etd}`
                        })
                    );
                });

                $("#layanan").trigger('change');
            }
        });
    });

    $("#layanan").on('change', function() {
        ongkir = parseInt($(this).val()) || 0;
        hitungTotal();
    });
});
</script>
<?= $this->endSection() ?>