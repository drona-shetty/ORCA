    <!-- ======= Sidebar ======= -->
    <aside id="sidebar" class="sidebar">
        <ul class="sidebar-nav" id="sidebar-nav">
            <li class="nav-item">
                @if (request()->is('yn-admin'))
                    <a class="nav-link" href="{{ url('yn-admin') }}">
                    @else
                        <a class="nav-link collapsed" href="{{ url('yn-admin') }}">
                @endif
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
                </a>
            </li><!-- End Dashboard Nav -->

            <li class="nav-heading">EDITORIAL</li>
            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/articles'))
                    <a class="nav-link" data-bs-target="#articles-nav" data-bs-toggle="collapse" href="#"
                        aria-expanded="true">
                    @else
                        <a class="nav-link collapsed" data-bs-target="#articles-nav" data-bs-toggle="collapse"
                            href="#" aria-expanded="false">
                @endif
                <i class="bi bi-journal-text"></i>
                <span>Articles</span>
                <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="articles-nav"
                    class="nav-content collapse <?= str_contains(url()->current(), '/yn-admin/articles') ? 'show' : '' ?>"
                    data-bs-parent="#sidebar-nav" style="">
                    <li>
                        <a href="{{ url('yn-admin/articles') }}"
                            class="<?= request()->is('yn-admin/articles') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>All</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/articles/create') }}"
                            class="<?= request()->is('yn-admin/articles/create') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Add</span>
                        </a>
                    </li>
                </ul>
            </li><!-- End Article Nav -->

            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/users'))
                    <a class="nav-link" data-bs-target="#users-nav" data-bs-toggle="collapse" href="#"
                        aria-expanded="true">
                    @else
                        <a class="nav-link collapsed" data-bs-target="#users-nav" data-bs-toggle="collapse"
                            href="#" aria-expanded="false">
                @endif
                <i class="bi bi-vector-pen"></i>
                <span>Authors</span>
                <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="users-nav"
                    class="nav-content collapse <?= str_contains(url()->current(), '/yn-admin/users') ? 'show' : '' ?>"
                    data-bs-parent="#sidebar-nav" style="">
                    <li>
                        <a href="{{ url('yn-admin/users') }}"
                            class="<?= request()->is('yn-admin/users') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>All</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/users/create') }}"
                            class="<?= request()->is('yn-admin/users/create') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Add</span>
                        </a>
                    </li>
                </ul>
            </li><!-- End User Nav -->

            <li class="nav-heading">SITE MANAGEMENT</li>
            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/consultancy'))
                    <a class="nav-link" href="{{ url('yn-admin/consultancy') }}">
                    @else
                        <a class="nav-link collapsed" href="{{ url('yn-admin/consultancy') }}">
                @endif
                <i class="bi bi-list-columns-reverse"></i>
                <span>Consultancy</span>
                </a>
            </li><!-- End Consultancy Nav -->

            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/category'))
                    <a class="nav-link" href="{{ url('yn-admin/category') }}">
                    @else
                        <a class="nav-link collapsed" href="{{ url('yn-admin/category') }}">
                @endif
                <i class="bi bi-list-columns-reverse"></i>
                <span>Category</span>
                </a>
            </li><!-- End Category Nav -->

            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/tags'))
                    <a class="nav-link" href="{{ url('yn-admin/tags') }}">
                    @else
                        <a class="nav-link collapsed" href="{{ url('yn-admin/tags') }}">
                @endif
                <i class="bi bi-tags-fill"></i>
                <span>Tag</span>
                </a>
            </li><!-- End Tag Nav -->

            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/province'))
                    <a class="nav-link" href="{{ url('yn-admin/province') }}">
                @else
                    <a class="nav-link collapsed" href="{{ url('yn-admin/province') }}">
                @endif
                <i class="bi bi-tags-fill"></i>
                <span>All Provinces</span>
                </a>
            </li><!-- End Province Nav -->

            <li class="nav-item">
                @if (request()->is('yn-admin/subscribers'))
                    <a class="nav-link" href="{{ url('yn-admin/subscribers') }}">
                    @else
                        <a class="nav-link collapsed" href="{{ url('yn-admin/subscribers') }}">
                @endif
                <i class="bi bi-people"></i>
                <span>Subscribers</span>
                </a>
            </li><!-- End Subscribers Nav -->

            <li class="nav-item">
                @if (request()->is('yn-admin/all-users'))
                    <a class="nav-link" href="{{ url('yn-admin/all-users') }}">
                    @else
                        <a class="nav-link collapsed" href="{{ url('yn-admin/all-users') }}">
                @endif
                <i class="bi bi-person"></i>
                <span>All Users</span>
                </a>
            </li><!-- End All Users Nav -->

            <li class="nav-item">
                @if (request()->is('yn-admin/graphsPage'))
                    <a class="nav-link" href="{{ url('yn-admin/graphsPage') }}">
                    @else
                        <a class="nav-link collapsed" href="{{ url('yn-admin/graphsPage') }}">
                @endif
                <i class="bi bi-people"></i>
                <span>Team Page</span>
                </a>
            </li>

            <li class="nav-item">
                @if (request()->is('yn-admin/fileUpload'))
                    <a class="nav-link" href="{{ url('yn-admin/fileUpload') }}">
                    @else
                        <a class="nav-link collapsed" href="{{ url('yn-admin/fileUpload') }}">
                @endif
                <i class="bi bi-people"></i>
                <span>File Uploader</span>
                </a>
            </li><!-- End GraphsPage Nav -->

            <li class="nav-heading">CONFERENCES & EVENTS</li>
            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/gcns26/'))
                    <a class="nav-link" data-bs-target="#gcns26-nav" data-bs-toggle="collapse" href="#"
                        aria-expanded="true">
                    @else
                        <a class="nav-link collapsed" data-bs-target="#gcns26-nav" data-bs-toggle="collapse"
                            href="#" aria-expanded="false">
                @endif
                <i class="bi bi-journal-text"></i>
                <span>GCNS 2026</span>
                <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="gcns26-nav"
                    class="nav-content collapse <?= str_contains(url()->current(), '/yn-admin/gcns26/') ? 'show' : '' ?>"
                    data-bs-parent="#sidebar-nav" style="">
                    <li>
                        <a href="{{ url('yn-admin/gcns26/registeration') }}"
                            class="<?= request()->is('yn-admin/gcns26/registeration') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Registerations Listing</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns26/schedule') }}"
                            class="<?= request()->is('yn-admin/gcns26/schedule') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Schedule</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns26/partner') }}"
                            class="<?= request()->is('yn-admin/gcns26/partner') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Partner</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns26/speaker') }}"
                            class="<?= request()->is('yn-admin/gcns26/speaker') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Speaker</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns26/convenors') }}"
                            class="<?= request()->is('yn-admin/gcns26/convenors') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Convenors</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns26/about') }}"
                            class="<?= request()->is('yn-admin/gcns26/about') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>About</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns26/media') }}"
                            class="<?= request()->is('yn-admin/gcns26/media') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Media</span>
                        </a>
                    </li>
                </ul>
            </li><!-- End GCNS 26 Nav -->

            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/gcns/'))
                    <a class="nav-link" data-bs-target="#gcns-nav" data-bs-toggle="collapse" href="#"
                        aria-expanded="true">
                    @else
                        <a class="nav-link collapsed" data-bs-target="#gcns-nav" data-bs-toggle="collapse"
                            href="#" aria-expanded="false">
                @endif
                <i class="bi bi-journal-text"></i>
                <span>GCNS 25</span>
                <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="gcns-nav"
                    class="nav-content collapse <?= str_contains(url()->current(), '/yn-admin/gcns/') ? 'show' : '' ?>"
                    data-bs-parent="#sidebar-nav" style="">
                    <li>
                        <a href="{{ url('yn-admin/gcns/registeration') }}"
                            class="<?= request()->is('yn-admin/gcns/registeration') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Registerations Listing</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns/schedule') }}"
                            class="<?= request()->is('yn-admin/gcns/schedule') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Schedule</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns/partner') }}"
                            class="<?= request()->is('yn-admin/gcns/partner') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Partner</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns/speaker') }}"
                            class="<?= request()->is('yn-admin/gcns/speaker') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Speaker</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns/convenors') }}"
                            class="<?= request()->is('yn-admin/gcns/convenors') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Convenors</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns/about') }}"
                            class="<?= request()->is('yn-admin/gcns/about') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>About</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns/media') }}"
                            class="<?= request()->is('yn-admin/gcns/media') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Media</span>
                        </a>
                    </li>
                </ul>
            </li><!-- End GCNS 25 Nav -->

            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/event'))
                    <a class="nav-link" data-bs-target="#event-nav" data-bs-toggle="collapse" href="#"
                        aria-expanded="true">
                    @else
                        <a class="nav-link collapsed" data-bs-target="#event-nav" data-bs-toggle="collapse"
                            href="#" aria-expanded="false">
                @endif
                <i class="bi bi-journal-text"></i>
                <span>GCNS 24</span>
                <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="event-nav"
                    class="nav-content collapse <?= str_contains(url()->current(), '/yn-admin/event') ? 'show' : '' ?>"
                    data-bs-parent="#sidebar-nav" style="">
                    <li>
                        <a href="{{ url('yn-admin/event/registeration') }}"
                            class="<?= request()->is('yn-admin/event/registeration') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Registerations Listing</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/event/schedule') }}"
                            class="<?= request()->is('yn-admin/event/schedule') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Schedule</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/event/partner') }}"
                            class="<?= request()->is('yn-admin/event/partner') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Partner</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/event/convenors') }}"
                            class="<?= request()->is('yn-admin/event/convenors') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Convenors</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/event/about') }}"
                            class="<?= request()->is('yn-admin/event/about') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>About</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/event/speaker') }}"
                            class="<?= request()->is('yn-admin/event/speaker') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Speaker</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/event/media') }}"
                            class="<?= request()->is('yn-admin/event/media') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Media</span>
                        </a>
                    </li>
                </ul>
            </li><!-- End GCNS 24 Nav -->

            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/gcns23'))
                    <a class="nav-link" data-bs-target="#gcns23-nav" data-bs-toggle="collapse" href="#"
                        aria-expanded="true">
                    @else
                        <a class="nav-link collapsed" data-bs-target="#gcns23-nav" data-bs-toggle="collapse"
                            href="#" aria-expanded="false">
                @endif
                <i class="bi bi-journal-text"></i>
                <span>GCNS 23</span>
                <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="gcns23-nav"
                    class="nav-content collapse <?= str_contains(url()->current(), '/yn-admin/gcns23') ? 'show' : '' ?>"
                    data-bs-parent="#sidebar-nav" style="">
                    <li>
                        <a href="{{ url('yn-admin/gcns23/registeration') }}"
                            class="<?= request()->is('yn-admin/gcns23/registeration') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Registerations Listing</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns23/schedule') }}"
                            class="<?= request()->is('yn-admin/gcns23/schedule') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Schedule</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns23/partner') }}"
                            class="<?= request()->is('yn-admin/gcns23/partner') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Partner</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns23/convenors') }}"
                            class="<?= request()->is('yn-admin/gcns23/convenors') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Convenors</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns23/speaker') }}"
                            class="<?= request()->is('yn-admin/gcns23/speaker') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Speaker</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns23/about') }}"
                            class="<?= request()->is('yn-admin/gcns23/about') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>About</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns23/media') }}"
                            class="<?= request()->is('yn-admin/gcns23/media') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Media</span>
                        </a>
                    </li>
                </ul>
            </li><!-- End GCNS 23 Nav -->

            <li class="nav-heading">ORCA RESOURCES</li>
            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/event-page-speakers'))
                    <a class="nav-link" href="{{ url('yn-admin/event-page-speakers') }}">
                @else
                    <a class="nav-link collapsed" href="{{ url('yn-admin/event-page-speakers') }}">
                @endif
                <i class="bi bi-person-lines-fill"></i>
                <span>Event Page Speakers</span>
                </a>
            </li>

            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/orcafiles'))
                    <a class="nav-link" data-bs-target="#orcafiles-nav" data-bs-toggle="collapse" href="#"
                        aria-expanded="true">
                    @else
                        <a class="nav-link collapsed" data-bs-target="#orcafiles-nav" data-bs-toggle="collapse"
                            href="#" aria-expanded="false">
                @endif
                <i class="bi bi-journal-text"></i>
                <span>Orcafiles</span>
                <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="orcafiles-nav"
                    class="nav-content collapse <?= str_contains(url()->current(), '/yn-admin/orcafiles') ? 'show' : '' ?>"
                    data-bs-parent="#sidebar-nav" style="">
                    <li>
                        <a href="{{ url('yn-admin/orcafiles') }}"
                            class="<?= request()->is('yn-admin/orcafiles') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>All</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/orcafiles/create') }}"
                            class="<?= request()->is('yn-admin/orcafiles/create') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Add</span>
                        </a>
                    </li>
                </ul>
            </li><!-- End OrcaFile Nav -->

            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/episodesofexchanges'))
                    <a class="nav-link" data-bs-target="#episodesofexchanges-nav" data-bs-toggle="collapse"
                        href="#"
                        aria-expanded="true">
                    @else
                        <a class="nav-link collapsed" data-bs-target="#episodesofexchanges-nav"
                            data-bs-toggle="collapse"
                            href="#" aria-expanded="false">
                @endif
                <i class="bi bi-journal-text"></i>
                <span>Episodes of Exchanges</span>
                <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="episodesofexchanges-nav"
                    class="nav-content collapse <?= str_contains(url()->current(), '/yn-admin/episodesofexchanges') ? 'show' : '' ?>"
                    data-bs-parent="#sidebar-nav" style="">
                    <li>
                        <a href="{{ url('yn-admin/episodesofexchanges') }}"
                            class="<?= request()->is('yn-admin/episodesofexchanges') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>All</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/episodesofexchanges/create') }}"
                            class="<?= request()->is('yn-admin/episodesofexchanges/create') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Add</span>
                        </a>
                    </li>
                </ul>
            </li><!-- End DMArticle Nav -->
        </ul>
    </aside>
    <!-- End Sidebar-->
    <div class="orca-sidebar-backdrop" id="orca-sidebar-backdrop"></div>
