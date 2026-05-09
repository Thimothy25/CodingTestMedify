<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

<script>
    var start_date = '';
    var end_date = '';
    var data_per_fetch = 500;
    var data_fetched = 0;

    $(document).ready(function() {
        $('#table').DataTable({
            searching: false,
            // Mengubah default order ke kolom ke-1 (Kode) karena kolom ke-0 (Foto) berisi gambar
            order: [[1, 'asc']], 
        });
        getData()
    });

    $('.btn-get-data').click(function() {
        getData()
    })

    function getData(){
        
        $('#loading-filter').show();
        var dataTableObj = $('#table').DataTable();
        var filter_kode = $('#filter-kode').val()
        var filter_nama = $('#filter-nama').val()
        var filter_harga_min = $('#filter-harga-min').val()
        var filter_harga_max = $('#filter-harga-max').val()
        dataTableObj.clear().draw();

        $.ajax({
            url: '{{url("master-items/search")}}',
            dataType: 'json',
            tryCount: 0,
            retryLimit: 3,
            data: {
                kode: filter_kode,
                nama: filter_nama,
                hargamin: filter_harga_min,
                hargamax: filter_harga_max
            },
            success: function(results) {
                var data = results.data

                $.each(data, function(index, item) {
                    var array_temp = [];
                    
                    // Hitung Harga Jual (Harga Beli + Laba%)
                    var harga_jual = item.harga_beli + (item.harga_beli * item.laba / 100);
                    harga_jual = Math.round(harga_jual);
                    
                    var kode = item.kode;

                    // 1. Render Kolom Foto (Sesuai Soal Nomor 1)
                    var foto_url = item.foto 
                        ? `{{ asset('uploads') }}/` + item.foto 
                        : `https://via.placeholder.com/50`;
                        
                    var foto_html = `<img src="` + foto_url + `" width="50" height="50" style="object-fit: cover; border-radius: 4px;">`;

                    // 2. Render Tombol View
                    var html_action = `<a href="{{url('master-items/view/')}}/` + kode + `" class="btn btn-primary btn-sm">View</a>`;

                    // 3. Masukkan ke array sesuai urutan Header di table.blade.php
                    array_temp.push(foto_html);        // Kolom 1: Foto
                    array_temp.push(item.kode);        // Kolom 2: Kode
                    array_temp.push(item.nama);        // Kolom 3: Nama
                    array_temp.push(item.jenis);       // Kolom 4: Jenis
                    array_temp.push(item.harga_beli);  // Kolom 5: Harga Beli
                    array_temp.push(harga_jual);       // Kolom 6: Harga Jual
                    array_temp.push(item.supplier);    // Kolom 7: Supplier
                    array_temp.push(html_action);      // Kolom 8: Action

                    dataTableObj.row.add(array_temp).draw(true);
                });
                $('#loading-filter').hide();
            },
            error: function(xhr, textStatus, errorThrown) {
                this.tryCount++;
                if (this.tryCount <= this.retryLimit) {
                    $.ajax(this);
                    return;
                }
                alert('Terjadi kesalahan server, tidak dapat mengambil data')
                $('#loading-filter').hide();

                return;
            }
        })
    }
</script>