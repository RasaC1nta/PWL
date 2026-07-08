<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-lg-6">
        <?= form_open('buy', 'class="row g-3"') ?>

        <?= form_hidden('username', session()->get('username')) ?>

        <?= form_input([
            'type' => 'hidden', 
            'name' => 'total_harga', 
            'id' => 'total_harga']) ?>

        <div class="col-12">
            <?= form_label('Nama', 'nama', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'     => 'nama',
                'id'       => 'nama',
                'class'    => 'form-control',
                'value'    => session()->get('username'),
                'readonly' => true]) ?>
        </div>
        <div class="col-12">
            <?= form_label('Alamat', 'alamat', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'  => 'alamat',
                'id'    => 'alamat',
                'class' => 'form-control']) ?>
        </div> 
        <div class="col-12"> 
            <?= form_label('Kelurahan', 'kelurahan', ['class' => 'form-label']) ?>
            <?= form_dropdown('kelurahan', [], '', ['id' => 'kelurahan', 'class' => 'form-control']) ?>
            <strong>select kelurahan</strong>
        </div>
        <div class="col-12"> 
            <?= form_label('Layanan', 'layanan', ['class' => 'form-label']) ?> 
            <?= form_dropdown('layanan', [], '', ['id' => 'layanan', 'class' => 'form-control']) ?>
            <strong>select layanan</strong>
        </div>
        <div class="col-12">
            <?= form_label('Ongkir', 'ongkir', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'     => 'ongkir',
                'id'       => 'ongkir',
                'class'    => 'form-control',
                'readonly' => true]) ?>
        </div>

        <div class="col-12 mt-3">
            <?= form_label('Kode Voucher', 'voucher_code', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'  => 'voucher_code',
                'id'    => 'voucher_code',
                'class' => 'form-control',
                'placeholder' => 'Masukkan kode voucher']) ?>
            <small class="text-muted">Tersedia: PROMO2025 (10%), PROMO2026 (15%), AKHIRTAHUN (25%)</small>
        </div>

        <div class="col-12 mt-4">
            <?= form_submit(
                'submit',
                'Buat Pesanan',
                ['class' => 'btn btn-primary w-100']) ?>
        </div>

        <?= form_close() ?> 
    </div>

    <div class="col-lg-6">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Nama</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Jumlah</th>
                    <th scope="col">Sub Total</th>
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
                            <td><?= number_to_currency($item['price'] * $item['qty'], 'IDR') ?></td>
                        </tr>
                <?php
                    endforeach;
                endif;
                ?>
                <tr>
                    <td colspan="2" class="text-end border-0">Subtotal</td>
                    <td colspan="2" class="border-0"><?= number_to_currency($total, 'IDR') ?></td>
                </tr>
                <tr>
                    <td colspan="2" class="text-end text-danger border-0">Diskon Voucher</td>
                    <td colspan="2" class="text-danger border-0"><span id="view_diskon">-IDR 0</span></td>
                </tr>
                <tr>
                    <td colspan="2" class="text-end border-0">Biaya Jasa</td>
                    <td colspan="2" class="border-0"><span id="view_jasa">IDR 0</span></td>
                </tr>
                <tr>
                    <td colspan="2" class="text-end text-success border-0">Free Mouse</td>
                    <td colspan="2" class="text-success border-0"><span id="view_mouse">-IDR 0</span></td>
                </tr>
                <tr class="table-active border-primary">
                    <td colspan="2" class="text-end fw-bold">Subtotal<br><small class="fw-normal">(+Jasa -Voucher -Free Mouse)</small></td>
                    <td colspan="2" class="fw-bold align-middle"><span id="view_subtotal2"><?= number_to_currency($total, 'IDR') ?></span></td>
                </tr>
                <tr>
                    <td colspan="2" class="text-end fw-bold">Grand Total<br><small class="fw-normal">(incl. Ongkir)</small></td>
                    <td colspan="2" class="fw-bold fs-5 align-middle"><span id="total"><?= number_to_currency($total, 'IDR') ?></span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
$(document).ready(function() {
    
    let ongkir = 0;
    let subtotal = <?= $total ?>;
    
    // Hitung total saat pertama kali halaman di-load
    hitungTotal();

    function hitungTotal() {
        let diskon_persen = 0;
        let kode_voucher = $('#voucher_code').val();
        
        // Mencegah error jika input kosong
        if(kode_voucher) {
            kode_voucher = kode_voucher.trim().toUpperCase();
        } else {
            kode_voucher = "";
        }
        
        if (kode_voucher === 'PROMO2025') diskon_persen = 0.10;
        else if (kode_voucher === 'PROMO2026') diskon_persen = 0.15;
        else if (kode_voucher === 'AKHIRTAHUN') diskon_persen = 0.25;

        // Hitung Komponen
        let diskon_voucher = subtotal * diskon_persen;
        let biaya_jasa = subtotal <= 10000000 ? subtotal * 0.01 : subtotal * 0.02;
        let free_mouse = subtotal >= 15000000 ? 150000 : 0;
        
        let subtotal2 = subtotal + biaya_jasa - diskon_voucher - free_mouse;
        let grand_total = subtotal2 + ongkir;

  
        if (diskon_persen > 0) {
            $("#view_diskon").text(`-IDR ${diskon_voucher.toLocaleString('id-ID')} (${diskon_persen * 100}%)`);
        } else {
            $("#view_diskon").text(`-IDR 0`);
        }
        
        $("#view_jasa").text(`IDR ${biaya_jasa.toLocaleString('id-ID')}`);
        $("#view_mouse").text(`-IDR ${free_mouse.toLocaleString('id-ID')}`);
        $("#view_subtotal2").text(`IDR ${subtotal2.toLocaleString('id-ID')}`);
        
        $("#ongkir").val(ongkir);
        $("#total").text(`IDR ${grand_total.toLocaleString('id-ID')}`);
        $("#total_harga").val(grand_total);
    }

    // Eksekusi hitungan saat user mengetik voucher
    $('#voucher_code').on('keyup', function() {
        hitungTotal();
    });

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

    $("#kelurahan").on('change', function () {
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
                data.forEach(function (item) {
                    $("#layanan").append(
                        $('<option>', {
                            value: item.cost,
                            text: `${item.description} (${item.service}) : estimasi ${item.etd}`
                        })
                    );
                });
            }   
        });
    });

    $("#layanan").on('change', function() {
        ongkir = parseInt($(this).val());
        hitungTotal();
    }); 

});
</script>
<?= $this->endSection() ?>