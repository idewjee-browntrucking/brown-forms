
@push('styles')
    <style src="https://cdn.datatables.net/responsive/2.3.0/css/responsive.datatables.min.css"></style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/datatables.net-responsive-bs4/2.3.0/responsive.bootstrap4.css" integrity="sha512-tniQC165x6fv0bDS2IzW2vBUkig369qnMRvxeMV8HYJ/K4+e3PIaZElgl8hcvLTIRl1W+SFPN+qwj194vtDsxw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
@endpush
@push('scripts')
    <!-- This is data table -->
    <script src="/assets/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/datatables.net-responsive-bs4/2.3.0/responsive.bootstrap4.min.js" integrity="sha512-Isz8YdCq0qR8rvj22HWFFfj9vi+ambuHruMv9ctDBb2BDiSfOcY76BcoH5uSVj1nHDbCUb9qeG2CDSTYkaf8QQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>


    <script>
        $(document).ready(function () {
            $('.table').DataTable({
                bAutoWidth: false,
                responsive: {
                    details: {
                        renderer: $.fn.dataTable.Responsive.renderer.listHiddenNodes()
                    }
                }
            });
        });
    </script>
    <!-- end - This is for export functionality only -->
@endpush
