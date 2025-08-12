<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme sikado-menu-theme"
    style="box-shadow:0 0.125rem 0.625rem 0 rgba(76, 78, 100, 0.22)">
    <div class="app-brand demo">
        <a href="index.html" class="app-brand-link d-flex align-items-center">
            <div
                style="width: 50px; height: 50px; background-color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                <img src="{{ asset('assets/assets/img/login/logo-rme-kc-ps.png') }}" alt="Logo" width="30"
                    height="30">
            </div>
            <span class="app-brand-text demo menu-text sikado-menu-text fw-bold ms-2">Cahaya Pet shop</span>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>
    <ul class="menu-inner py-1">

        <li class="menu-item {{ $title == 'Dashboard' ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons mdi mdi-home-outline"></i>
                <div data-i18n="Dashboards">Dashboards</div>
            </a>
        </li>

        @can('Pengguna-list')
            <li class="menu-item {{ $title == 'Pengguna' ? 'active' : '' }}">
                <a href="{{ route('user') }}" class="menu-link">
                    <i class="menu-icon tf-icons mdi mdi-account-group"></i>
                    <div data-i18n="Data Pengguna">Data Pengguna</div>
                </a>
            </li>
        @endcan

        {{-- @can('Data-Rawat-Inap')
            <li class="menu-item {{ $title == 'Data Rawat Inap' ? 'active' : '' }}">
                <a href="{{ route('ranap') }}" class="menu-link">
                    <i class="menu-icon tf-icons mdi mdi-hospital-building"></i>
                    <div data-i18n="Data Rawat Inap">Data Rawat Inap</div>
                </a>
            </li>
        @endcan --}}
        @can('Data-Rawat-Inap')
            <li class="menu-item {{ $title == 'Data Rawat Inap' ? 'active' : '' }}">
                <a href="javascript:void(0);" class="menu-link" id="menuRawatInap">
                    <i class="menu-icon tf-icons mdi mdi-hospital-building"></i>
                    <div data-i18n="Data Rawat Inap">Data Rawat Inap</div>
                </a>
            </li>
        @endcan

        @can('Data-Rawat-Jalan')
            <li class="menu-item {{ $title == 'Data Rawat Jalan' ? 'active' : '' }}">
                <a href="{{ route('rajal') }}" class="menu-link">
                    <i class="menu-icon tf-icons mdi mdi-walk"></i>
                    <div data-i18n="Data Rawat Jalan">Data Rawat Jalan</div>
                </a>
            </li>
        @endcan

        @can('Data-Master')
            <li
                class="menu-item{{ in_array($title, ['Master Pasien', 'Master Obat', 'Master Tindakan']) ? ' active' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle" id="toggleDataMaster">
                    <i class="menu-icon tf-icons mdi mdi-database"></i>
                    <div data-i18n="Data Master">Data Master</div>
                </a>
                <ul class="submenu-list" id="submenuDataMaster" style="display: none;">
                    <li class="menu-item{{ $title == 'Master Pasien' ? ' active' : '' }}">
                        <a href="{{ route('pasien') }}" class="menu-link">
                            <i class="menu-icon tf-icons mdi mdi-account-heart-outline"></i>
                            <div data-i18n="Master Pasien">Master Pasien</div>
                        </a>
                    </li>
                    <li class="menu-item{{ $title == 'Master Obat' ? ' active' : '' }}">
                        <a href="{{ route('obat-tindakan') }}" class="menu-link">
                            <i class="menu-icon tf-icons mdi mdi-pill"></i>
                            <div data-i18n="Master Obat">Master Obat/Tindakan</div>
                        </a>
                    </li>
                    <li class="menu-item{{ $title == 'Master Tindakan' ? ' active' : '' }}">
                        <a href="{{ route('tindakan') }}" class="menu-link">
                            <i class="menu-icon tf-icons mdi mdi-medical-bag"></i>
                            <div data-i18n="Master Tindakan">Master Tindakan</div>
                        </a>
                    </li>
                </ul>
            </li>
        @endcan

        <li class="menu-item {{ $title == 'Pengaturan' ? 'active' : '' }}">
            <a href="{{ route('pengaturan') }}" class="menu-link">
                <i class="menu-icon tf-icons mdi mdi-cog-outline"></i>
                <div data-i18n="Pengaturan">Pengaturan</div>
            </a>
        </li>

        </li>
    </ul>
</aside>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        const submenu = $('#submenuDataMaster');
        const parentItem = submenu.closest('.menu-item');

        if (submenu.find('.menu-item.active').length > 0) {
            submenu.show();
            parentItem.addClass('open');
        } else {
            submenu.hide();
            parentItem.removeClass('open');
        }

        $('#toggleDataMaster').click(function() {
            submenu.slideToggle();
            parentItem.toggleClass('open');
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        $('#menuRawatInap').on('click', function(e) {
            e.preventDefault();
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'info',
                title: 'Fitur ini sedang dalam proses develop 😊',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        });
    });
</script>
