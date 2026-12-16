    <div class="orca-command-overlay" id="orca-command-overlay" aria-hidden="true">
        <div class="orca-command-dialog" role="dialog" aria-modal="true" aria-labelledby="orca-command-title">
            <div class="orca-command-input-wrap"><i class="bi bi-search"></i><input id="orca-command-input" type="search" autocomplete="off" placeholder="Search admin pages and actions..." aria-label="Search admin pages and actions"><kbd>ESC</kbd></div>
            <div class="orca-command-label" id="orca-command-title">QUICK NAVIGATION</div>
            <div class="orca-command-results" id="orca-command-results">
                <a href="{{ url('yn-admin') }}" data-search="dashboard overview"><i class="bi bi-grid"></i><span>Dashboard</span><small>Overview</small></a>
                <a href="{{ url('yn-admin/articles') }}" data-search="articles content editorial"><i class="bi bi-journal-text"></i><span>Articles</span><small>Manage content</small></a>
                <a href="{{ url('yn-admin/articles/create') }}" data-search="new create write article"><i class="bi bi-plus-circle"></i><span>Create article</span><small>New content</small></a>
                <a href="{{ url('yn-admin/users') }}" data-search="authors contributors users"><i class="bi bi-people"></i><span>Authors</span><small>Contributors</small></a>
                <a href="{{ url('yn-admin/category') }}" data-search="categories"><i class="bi bi-collection"></i><span>Categories</span><small>Content taxonomy</small></a>
                <a href="{{ url('yn-admin/tags') }}" data-search="tags keywords"><i class="bi bi-tags"></i><span>Tags</span><small>Content taxonomy</small></a>
                <a href="{{ url('yn-admin/subscribers') }}" data-search="subscribers newsletter"><i class="bi bi-envelope"></i><span>Subscribers</span><small>Newsletter</small></a>
                <a href="{{ url('yn-admin/fileUpload') }}" data-search="files uploads media library"><i class="bi bi-folder2-open"></i><span>File library</span><small>Media and documents</small></a>
                <a href="{{ url('yn-admin/province') }}" data-search="province mapping china"><i class="bi bi-map"></i><span>Province data</span><small>Mapping China</small></a>
                <a href="{{ url('yn-admin/graphsPage') }}" data-search="team page members"><i class="bi bi-diagram-3"></i><span>Team page</span><small>Website content</small></a>
                <a href="{{ url('yn-admin/gcns26/schedule') }}" data-search="gcns 2026 conference schedule"><i class="bi bi-calendar-event"></i><span>GCNS 2026</span><small>Conference management</small></a>
                <a href="{{ url('yn-admin/consultancy') }}" data-search="consultancy projects enquiries"><i class="bi bi-briefcase"></i><span>Consultancy</span><small>Projects and enquiries</small></a>
            </div>
            <div class="orca-command-footer"><span><kbd>↑</kbd> <kbd>↓</kbd> Navigate</span><span><kbd>↵</kbd> Open</span><span><kbd>ESC</kbd> Close</span></div>
        </div>
    </div>
