<script>
    var menus = {
        "oneThemeLocationNoMenus": "",
        "moveUp": '{{ __('menu-builder.move_up') }}',
        "moveDown": '{{ __('menu-builder.move_down') }}',
        "moveToTop": '{{ __('menu-builder.move_top') }}',
        "moveUnder": '{{ __('menu-builder.move_under') }}',
        "moveOutFrom": '{{ __('menu-builder.move_out_from') }}',
        "under": '{{ __('menu-builder.under') }}',
        "outFrom": '{{ __('menu-builder.out_from') }}',
        "menuFocus": '{{ __('menu-builder.menu_focus') }}',
        "deleteMenu": '{{ __('menu-builder.deleting_this_menu') }}',
        "enterMenuName": '{{ __('menu-builder.enter_menu_name') }}',
        "subMenuFocus": '{{ __('menu-builder.submenu_focus') }}'
    };
    var arraydata = [];
    var addcustommenur = '{{ route('admin.menus.items.create') }}';
    var updateitemr = '{{ route('admin.menus.items.update') }}';
    var generatemenucontrolr = '{{ route('admin.menus.update') }}';
    var deleteitemmenur = '{{ route('admin.menus.items.delete') }}';
    var deletemenugr = '{{ route('admin.menus.delete') }}';
    var createnewmenur = '{{ route('admin.menus.create') }}';
    var csrftoken = "{{ csrf_token() }}";
    var menuwr = "{{ url()->current() }}";

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': csrftoken
        }
    });
</script>
<script type="text/javascript" src="{{ asset('assets/vendor/menu-builder/scripts.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/vendor/menu-builder/scripts2.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/vendor/menu-builder/menu.js') }}"></script>
