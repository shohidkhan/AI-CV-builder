<!-- latest jquery-->
<script src="{{ asset('backend/assets/js/jquery-3.6.3.min.js') }}"></script>

<!-- Bootstrap js-->
<script src="{{ asset('backend/assets/vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>

<!-- Simple bar js-->
<script src="{{ asset('backend/assets/vendor/simplebar/simplebar.js') }}"></script>

<!-- phosphor js -->
<script src="{{ asset('backend/assets/vendor/phosphor/phosphor.js') }}"></script>

<!-- slick-file -->
<script src="{{ asset('backend/assets/vendor/slick/slick.min.js') }}"></script>

<!-- apexcharts-->
<script src="{{ asset('backend/assets/vendor/apexcharts/apexcharts.min.js') }}"></script>

<!-- Customizer js-->
<script src="{{ asset('backend/assets/js/customizer.js') }}"></script>

<!-- prism js-->
<script src="{{ asset('backend/assets/vendor/prism/prism.min.js') }}"></script>

<!-- Ecommerce js-->
<script src="{{ asset('backend/assets/js/sweetalert.min.js') }}"></script>

<!-- Trumbowyg js -->
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/Trumbowyg/2.27.3/trumbowyg.min.js"
    integrity="sha512-YJgZG+6o3xSc0k5wv774GS+W1gx0vuSI/kr0E0UylL/Qg/noNspPtYwHPN9q6n59CTR/uhgXfjDXLTRI+uIryg=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script> --}}

    <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>

<!-- Ecommerce js-->
<script src="{{ asset('backend/assets/js/ecommerce_dashboard.js') }}"></script>

<!-- App js-->
<script src="{{ asset('backend/assets/js/script.js') }}"></script>

{{-- Custom JS --}}
<script src="{{ asset('backend/assets/js/custom.js') }}"></script>

<script>
    $('#trumbowyg').trumbowyg()
</script>

@livewireScripts
@stack('script')
