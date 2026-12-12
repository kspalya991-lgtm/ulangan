<!-- JQUERY -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- BOOTSTRAP 5.3.8 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<!-- DATATABLES -->
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.bootstrap5.min.js"></script>
<!-- INISIALISASI DATATABLES -->
<script>
document.addEventListener('DOMContentLoaded',function(){
    document.querySelectorAll('.datatable').forEach(function(table){
        new DataTable(table,{
            pageLength:10,
            lengthChange:true,
            ordering:true,
            searching:true,
            language:{
                search:'Cari:',
                lengthMenu:'Tampilkan _MENU_ data',
                info:'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty:'Tidak ada data',
                zeroRecords:'Data tidak ditemukan',
                paginate:{
                    first:'Awal',
                    last:'Akhir',
                    next:'Berikutnya',
                    previous:'Sebelumnya'
                }
            }
        });
    });
});
</script>
</div>
</body>
</html>
