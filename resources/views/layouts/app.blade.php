
<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head')
    @stack('styles')

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        .select2-container {
            min-width: 150px;
        }

        .select2-container .select2-selection--single {
            height: 38px !important;
            border: 1px solid #ced9e2 !important;
            border-radius: 8px !important;
            display: flex !important;
            align-items: center !important;
            padding: 0 8px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #40566b;
            line-height: normal !important;
            padding-left: 4px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px !important;
        }

        /* Tampilan dropdown */
        .select2-dropdown {
            border: 1px solid #ced9e2 !important;
            border-radius: 8px !important;
            overflow: hidden;
        }

        /* Kolom pencarian */
        .select2-search__field {
            border: 1px solid #ced9e2 !important;
            border-radius: 6px !important;
            padding: 7px !important;
            outline: none !important;
        }
    </style>
</head>

<body>
    <div class="ek-app-shell">
        @include('layouts.sidebar')

        <div class="main-content">
            @include('layouts.navbar')

            @yield('content')
        </div>
    </div>

    @include('layouts.partials.scripts')

    <!-- JavaScript Select2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function () {

            $('.searchable-select').each(function () {
                let select = $(this);

                let defaultPlaceholder = select.find('option:first').text().trim();

                let searchPlaceholder = select.data('search-placeholder') || 'Cari pilihan...';

                select.select2({
                    width: '100%',
                    placeholder: defaultPlaceholder,
                    minimumResultsForSearch: 0
                });

                select.on('select2:open', function () {
                    $('.select2-container--open .select2-search__field')
                        .attr('placeholder', searchPlaceholder);
                });
            });

        });
    </script>

    @stack('scripts')
</body>
</html>
