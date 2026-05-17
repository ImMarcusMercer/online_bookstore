@extends('layout.main')

@section('title', 'Import / Export')

@push('styles')
<style>
    .ie-wrap{max-width:1320px;margin:0 auto}
    .ie-title{font-size:30px;font-weight:900;color:#fff;margin-bottom:6px}
    .ie-subtitle{color:rgba(255,255,255,.82);max-width:920px;line-height:1.55;margin-bottom:18px}
    .ie-kpis{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:18px}
    .ie-kpi{background:rgba(255,255,255,.94);border:1px solid rgba(43,27,18,.12);border-radius:18px;padding:16px;box-shadow:0 10px 24px rgba(17,24,39,.05)}
    .ie-kpi-label{font-size:12px;font-weight:800;color:#6b7280;text-transform:uppercase;letter-spacing:.06em}
    .ie-kpi-value{font-size:28px;font-weight:900;color:#2b1b12;line-height:1.1;margin-top:6px}
    .ie-kpi-note{font-size:12px;color:#6b7280;margin-top:6px;line-height:1.45}
    .ie-nav{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:18px}
    .ie-nav-link{display:inline-flex;align-items:center;justify-content:center;padding:12px 16px;border-radius:999px;font-weight:900;text-decoration:none;background:rgba(255,255,255,.16);color:#fff;border:1px solid rgba(255,255,255,.1);backdrop-filter:blur(6px)}
    .ie-nav-link.active{background:#fff;color:#2b1b12}
    .ie-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
    .ie-stack{display:grid;gap:14px}
    .ie-card{background:rgba(255,255,255,.94);border-radius:18px;border:1px solid rgba(43,27,18,.12);overflow:hidden;box-shadow:0 10px 24px rgba(17,24,39,.05)}
    .ie-head{padding:14px 16px;border-bottom:1px solid rgba(43,27,18,.1);display:flex;align-items:center;justify-content:space-between;gap:12px}
    .ie-head-title{font-weight:900;color:#2b1b12}
    .ie-head-note{font-size:12px;color:#6b7280;line-height:1.45}
    .ie-body{padding:16px}
    .ie-field{margin-bottom:12px}
    .ie-field:last-child{margin-bottom:0}
    .ie-field label{display:block;font-weight:800;margin-bottom:6px;color:#2b1b12}
    .ie-field input,.ie-field select{width:100%;padding:10px 12px;border-radius:12px;border:1px solid #d6d3d1;background:#fff}
    .ie-field-inline{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
    .ie-actions{display:flex;gap:10px;flex-wrap:wrap}
    .ie-btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 14px;border-radius:12px;font-weight:900;text-decoration:none;border:none;cursor:pointer}
    .ie-btn-primary{background:#3b2217;color:#fff}
    .ie-btn-ghost{background:#f5f5f4;color:#2b1b12;border:1px solid #d6d3d1}
    .ie-btn-link{color:#3b2217;font-weight:800;text-decoration:none}
    .ie-pill{display:inline-flex;align-items:center;padding:5px 10px;border-radius:999px;background:#f3f4f6;font-size:12px;font-weight:800;color:#374151}
    .ie-muted{font-size:12px;color:#6b7280;line-height:1.5}
    .ie-helper{padding:12px 14px;border-radius:14px;background:#fafaf9;border:1px solid #e7e5e4;color:#44403c;font-size:13px;line-height:1.6}
    .ie-check-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}
    .ie-check-grid label{display:flex;gap:8px;align-items:center;padding:10px;border:1px solid #e7e5e4;border-radius:12px;background:#fff;font-weight:700}
    .ie-book-picker{border:1px solid #e7e5e4;border-radius:14px;overflow:hidden;background:#fff}
    .ie-book-picker-toolbar{display:flex;align-items:center;gap:8px;justify-content:space-between;padding:10px 12px;border-bottom:1px solid #e7e5e4;background:#fafaf9}
    .ie-book-picker-list{max-height:320px;overflow:auto;padding:8px}
    .ie-book-option{display:flex;gap:10px;align-items:flex-start;padding:10px;border-radius:12px}
    .ie-book-option:hover{background:#fafaf9}
    .ie-book-option input{width:auto;margin-top:3px}
    .ie-book-meta{font-size:12px;color:#6b7280}
    .ie-table-wrap{overflow:auto}
    .ie-table{width:100%;border-collapse:collapse}
    .ie-table th,.ie-table td{padding:10px 8px;border-bottom:1px solid #e7e5e4;text-align:left;font-size:14px;vertical-align:top;color:#2b1b12}
    .ie-table th{font-size:12px;text-transform:uppercase;letter-spacing:.04em;color:#6b7280}
    .ie-failure-list{margin-top:8px;padding-left:18px}
    .ie-failure-list li{margin-bottom:4px;font-size:12px}
    .ie-overview-grid{display:grid;grid-template-columns:1.3fr .7fr;gap:14px}
    .ie-quick-links{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
    .ie-quick-link{display:flex;flex-direction:column;gap:6px;padding:14px;border-radius:16px;border:1px solid #e7e5e4;background:#fff;text-decoration:none;color:#2b1b12}
    .ie-quick-link strong{font-size:14px}
    .ie-quick-link span{font-size:12px;color:#6b7280;line-height:1.5}
    @media(max-width:1100px){
        .ie-kpis{grid-template-columns:repeat(2,minmax(0,1fr))}
        .ie-grid,.ie-overview-grid{grid-template-columns:1fr}
    }
    @media(max-width:768px){
        .ie-kpis,.ie-field-inline,.ie-check-grid,.ie-quick-links{grid-template-columns:1fr}
        .ie-book-picker-toolbar{flex-direction:column;align-items:stretch}
    }
</style>
@endpush

@section('content')
@php
    $currentSection = request('section', 'overview');
    $sections = ['overview', 'imports', 'exports', 'logs'];
    if (!in_array($currentSection, $sections, true)) {
        $currentSection = 'overview';
    }
@endphp
<div class="ie-wrap">
    <div class="ie-title">Import / Export Center</div>
    <div class="ie-subtitle">This page is now split into focused sections. Only one section is shown at a time so admins do not have to scroll through every tool and log table in one long page.</div>

    <div class="ie-kpis">
        <div class="ie-kpi">
            <div class="ie-kpi-label">Books ready</div>
            <div class="ie-kpi-value">{{ $books->count() }}</div>
            <div class="ie-kpi-note">Available for export filtering and actual-book selection.</div>
        </div>
        <div class="ie-kpi">
            <div class="ie-kpi-label">Customers</div>
            <div class="ie-kpi-value">{{ $customers->count() }}</div>
            <div class="ie-kpi-note">Available in order export filters.</div>
        </div>
        <div class="ie-kpi">
            <div class="ie-kpi-label">Import logs</div>
            <div class="ie-kpi-value">{{ $imports->total() }}</div>
            <div class="ie-kpi-note">Queued, completed, and failed import records.</div>
        </div>
        <div class="ie-kpi">
            <div class="ie-kpi-label">Export logs</div>
            <div class="ie-kpi-value">{{ $exports->total() }}</div>
            <div class="ie-kpi-note">Download history and export completion tracking.</div>
        </div>
    </div>

    <div class="ie-nav">
        @foreach($sections as $section)
            <a href="{{ route('admin.import-export.index', ['section' => $section]) }}#{{ $section }}" class="ie-nav-link {{ $currentSection === $section ? 'active' : '' }}">{{ ucfirst($section) }}</a>
        @endforeach
    </div>

    @if($currentSection === 'overview')
        <div class="ie-overview-grid" id="overview">
            <div class="ie-card">
                <div class="ie-head">
                    <div>
                        <div class="ie-head-title">How this center is organized</div>
                        <div class="ie-head-note">Overview gives shortcuts. Imports handles uploads. Exports handles downloads. Logs shows monitoring history.</div>
                    </div>
                </div>
                <div class="ie-body">
                    <div class="ie-helper" style="margin-bottom:14px;">The previous broken layout came from malformed tab markup, which caused controls to appear outside their intended area. This version removes that fragile structure and uses normal section links instead.</div>
                    <div class="ie-quick-links">
                        <a href="{{ route('admin.import-export.index', ['section' => 'imports']) }}#imports" class="ie-quick-link">
                            <strong>Open Imports</strong>
                            <span>Queue book and user imports, then download the required templates.</span>
                        </a>
                        <a href="{{ route('admin.import-export.index', ['section' => 'exports']) }}#exports" class="ie-quick-link">
                            <strong>Open Exports</strong>
                            <span>Run book, order, audit, user, and financial exports with filters.</span>
                        </a>
                        <a href="{{ route('admin.import-export.index', ['section' => 'logs']) }}#logs" class="ie-quick-link">
                            <strong>Open Logs</strong>
                            <span>Review failures, completion history, and file downloads.</span>
                        </a>
                        <a href="{{ route('admin.data-management.index') }}" class="ie-quick-link">
                            <strong>Data Management</strong>
                            <span>Return to the broader admin data management area.</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="ie-stack">
                <div class="ie-card">
                    <div class="ie-head">
                        <div>
                            <div class="ie-head-title">Quick files</div>
                            <div class="ie-head-note">Templates needed before importing.</div>
                        </div>
                    </div>
                    <div class="ie-body">
                        <div class="ie-actions">
                            <a class="ie-btn ie-btn-ghost" href="{{ route('admin.import-export.template.books') }}">Download Book CSV Template</a>
                            <a class="ie-btn ie-btn-ghost" href="{{ route('admin.import-export.template.users') }}">Download User CSV Template</a>
                        </div>
                    </div>
                </div>

                <div class="ie-card">
                    <div class="ie-head">
                        <div>
                            <div class="ie-head-title">Workflow</div>
                            <div class="ie-head-note">Recommended admin flow.</div>
                        </div>
                    </div>
                    <div class="ie-body">
                        <div class="ie-helper">Prepare your file from the template, queue the import from the Imports section, use Exports when you need filtered output, then confirm success or failures from the Logs section.</div>
                    </div>
                </div>
            </div>
        </div>
    @elseif($currentSection === 'imports')
        <div class="ie-grid" id="imports">
            <div class="ie-card">
                <div class="ie-head">
                    <div>
                        <div class="ie-head-title">Import Books</div>
                        <div class="ie-head-note">Bulk upload catalog data with duplicate handling.</div>
                    </div>
                    <span class="ie-pill">Books</span>
                </div>
                <div class="ie-body">
                    <div class="ie-helper" style="margin-bottom:14px;">Accepted file types: CSV, XLS, and XLSX. Files over 1,000 rows and Excel workbooks are queued for chunked processing; run php artisan queue:work while testing imports.</div>
                    <form method="POST" action="{{ route('admin.import-export.books.import') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="ie-field">
                            <label>Import File</label>
                            <input type="file" name="file" required>
                        </div>
                        <div class="ie-field">
                            <label>Duplicate Strategy</label>
                            <select name="duplicate_strategy" required>
                                <option value="skip">Skip duplicates</option>
                                <option value="update">Update duplicates</option>
                            </select>
                        </div>
                        <div class="ie-actions">
                            <button class="ie-btn ie-btn-primary" type="submit">Queue Book Import</button>
                            <a class="ie-btn ie-btn-ghost" href="{{ route('admin.import-export.template.books') }}">Download Book Template</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="ie-card">
                <div class="ie-head">
                    <div>
                        <div class="ie-head-title">Import Users</div>
                        <div class="ie-head-note">Bulk create admin or customer accounts from a template.</div>
                    </div>
                    <span class="ie-pill">Users</span>
                </div>
                <div class="ie-body">
                    <div class="ie-helper" style="margin-bottom:14px;">Use this for admin-side bulk onboarding. The template supports role, subscription tier, and password columns. CSV, XLS, and XLSX are supported; large files are queued automatically.</div>
                    <form method="POST" action="{{ route('admin.import-export.users.import') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="ie-field">
                            <label>User Import File</label>
                            <input type="file" name="file" required>
                        </div>
                        <div class="ie-actions">
                            <button class="ie-btn ie-btn-primary" type="submit">Queue User Import</button>
                            <a class="ie-btn ie-btn-ghost" href="{{ route('admin.import-export.template.users') }}">Download User Template</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @elseif($currentSection === 'exports')
        <div class="ie-grid" id="exports">
            <div class="ie-stack">
                <div class="ie-card">
                    <div class="ie-head">
                        <div>
                            <div class="ie-head-title">Export Books</div>
                            <div class="ie-head-note">Filter by category, price, stock, date, and selected book records.</div>
                        </div>
                        <span class="ie-pill">Catalog Export</span>
                    </div>
                    <div class="ie-body">
                        <form method="GET" action="{{ route('admin.import-export.books.export') }}">
                            <div class="ie-field-inline">
                                <div class="ie-field">
                                    <label>Format</label>
                                    <select name="format">
                                        <option value="csv">CSV</option>
                                        <option value="xlsx">XLSX</option>
                                        <option value="pdf">PDF</option>
                                    </select>
                                </div>
                                <div class="ie-field">
                                    <label>Category</label>
                                    <select name="category_id">
                                        <option value="">Any category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="ie-field-inline">
                                <div class="ie-field"><label>Min Price</label><input type="number" step="0.01" name="min_price"></div>
                                <div class="ie-field"><label>Max Price</label><input type="number" step="0.01" name="max_price"></div>
                            </div>

                            <div class="ie-field-inline">
                                <div class="ie-field">
                                    <label>Stock Status</label>
                                    <select name="stock_status">
                                        <option value="">Any</option>
                                        <option value="in_stock">In Stock</option>
                                        <option value="out_of_stock">Out of Stock</option>
                                    </select>
                                </div>
                                <div class="ie-field">
                                    <label>Created Date Range</label>
                                    <div class="ie-field-inline">
                                        <input type="date" name="from">
                                        <input type="date" name="to">
                                    </div>
                                </div>
                            </div>

                            <div class="ie-field">
                                <label>Select actual books</label>
                                <div class="ie-book-picker" id="bookPicker">
                                    <div class="ie-book-picker-toolbar">
                                        <input type="text" id="bookSearchInput" placeholder="Search title, author, ISBN, category..." style="flex:1;border:1px solid #d6d3d1;border-radius:10px;padding:8px 10px;">
                                        <span class="ie-pill"><span id="selectedBookCount">0</span> selected</span>
                                    </div>
                                    <div class="ie-book-picker-list" id="bookPickerList">
                                        @foreach($books as $book)
                                            <label class="ie-book-option" data-book-search="{{ strtolower($book->title.' '.$book->author.' '.$book->isbn.' '.($book->category?->name ?? '')) }}">
                                                <input type="checkbox" name="selected_book_ids[]" value="{{ $book->id }}" class="book-checkbox">
                                                <span>
                                                    <strong>{{ $book->title }}</strong>
                                                    <div class="ie-book-meta">{{ $book->author }} · {{ $book->isbn }} · {{ $book->category?->name ?? 'No category' }}</div>
                                                    <div class="ie-book-meta">₱ {{ number_format((float) $book->price, 2) }} · Stock {{ $book->stock_quantity }}</div>
                                                </span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="ie-muted" style="margin-top:6px;">Leave all unchecked to export every matching book. This replaces manual comma-separated book entry.</div>
                            </div>

                            <div class="ie-field">
                                <label>Choose export columns</label>
                                <div class="ie-check-grid">
                                    @foreach($bookColumns as $key => $label)
                                        <label><input type="checkbox" name="columns[]" value="{{ $key }}" checked> {{ $label }}</label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="ie-actions">
                                <button class="ie-btn ie-btn-primary" type="submit">Export Books</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="ie-card">
                    <div class="ie-head">
                        <div>
                            <div class="ie-head-title">Export Orders</div>
                            <div class="ie-head-note">Filter by status, customer, and date range.</div>
                        </div>
                        <span class="ie-pill">Orders</span>
                    </div>
                    <div class="ie-body">
                        <form method="GET" action="{{ route('admin.import-export.orders.export') }}">
                            <div class="ie-field-inline">
                                <div class="ie-field"><label>Format</label><select name="format"><option value="csv">CSV</option><option value="xlsx">XLSX</option><option value="pdf">PDF</option></select></div>
                                <div class="ie-field"><label>Status</label><select name="status"><option value="">Any</option><option value="pending">Pending</option><option value="processing">Processing</option><option value="completed">Completed</option><option value="cancelled">Cancelled</option></select></div>
                            </div>
                            <div class="ie-field">
                                <label>Customer</label>
                                <select name="user_id">
                                    <option value="">Any customer</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->email }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="ie-field-inline">
                                <div class="ie-field"><label>Date From</label><input type="date" name="from"></div>
                                <div class="ie-field"><label>Date To</label><input type="date" name="to"></div>
                            </div>
                            <div class="ie-actions">
                                <button class="ie-btn ie-btn-primary" type="submit">Export Orders</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="ie-stack">
                <div class="ie-card">
                    <div class="ie-head">
                        <div>
                            <div class="ie-head-title">Export Users</div>
                            <div class="ie-head-note">Generate administrative user data output.</div>
                        </div>
                        <span class="ie-pill">Users</span>
                    </div>
                    <div class="ie-body">
                        <form method="GET" action="{{ route('admin.import-export.users.export') }}">
                            <div class="ie-field-inline">
                                <div class="ie-field"><label>Format</label><select name="format"><option value="json">JSON</option><option value="csv">CSV</option><option value="xlsx">XLSX</option></select></div>
                                <div class="ie-field"><label><input type="checkbox" name="redact_pii" value="1" checked> Redact PII</label></div>
                            </div>
                            <div class="ie-actions">
                                <button class="ie-btn ie-btn-ghost" type="submit">Export Users</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="ie-card">
                    <div class="ie-head">
                        <div>
                            <div class="ie-head-title">Export Audit Logs</div>
                            <div class="ie-head-note">Extract compliance and security activity records.</div>
                        </div>
                        <span class="ie-pill">Audit</span>
                    </div>
                    <div class="ie-body">
                        <form method="GET" action="{{ route('admin.import-export.audit-logs.export') }}">
                            <div class="ie-field-inline">
                                <div class="ie-field"><label>Audit Format</label><select name="format"><option value="csv">CSV</option><option value="xlsx">XLSX</option><option value="pdf">PDF</option></select></div>
                                <div class="ie-field"><label>Event</label><input type="text" name="event" placeholder="updated, deleted, login_failed..."></div>
                            </div>
                            <div class="ie-field-inline">
                                <div class="ie-field"><label>Date From</label><input type="date" name="from"></div>
                                <div class="ie-field"><label>Date To</label><input type="date" name="to"></div>
                            </div>
                            <div class="ie-actions">
                                <button class="ie-btn ie-btn-ghost" type="submit">Export Audit Logs</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="ie-card">
                    <div class="ie-head">
                        <div>
                            <div class="ie-head-title">Export Financial Report</div>
                            <div class="ie-head-note">Generate grouped revenue and tax summaries.</div>
                        </div>
                        <span class="ie-pill">Finance</span>
                    </div>
                    <div class="ie-body">
                        <form method="GET" action="{{ route('admin.import-export.financial-report.export') }}">
                            <div class="ie-field-inline">
                                <div class="ie-field"><label>Format</label><select name="format"><option value="csv">CSV</option><option value="xlsx">XLSX</option><option value="pdf">PDF</option></select></div>
                                <div class="ie-field"><label>Group By</label><select name="group_by"><option value="day">Day</option><option value="month">Month</option></select></div>
                            </div>
                            <div class="ie-field-inline">
                                <div class="ie-field"><label>Date From</label><input type="date" name="from"></div>
                                <div class="ie-field"><label>Date To</label><input type="date" name="to"></div>
                            </div>
                            <div class="ie-field"><label>Estimated Tax Rate (%)</label><input type="number" step="0.01" name="tax_rate" value="12"></div>
                            <div class="ie-actions">
                                <button class="ie-btn ie-btn-primary" type="submit">Export Revenue & Tax Report</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @elseif($currentSection === 'logs')
        <div class="ie-grid" id="logs">
            <div class="ie-card">
                <div class="ie-head">
                    <div>
                        <div class="ie-head-title">Recent Import Logs</div>
                        <div class="ie-head-note">Track queue status, processed rows, and validation failures.</div>
                    </div>
                    <span class="ie-pill">Imports</span>
                </div>
                <div class="ie-body ie-table-wrap">
                    <table class="ie-table">
                        <thead><tr><th>ID</th><th>File</th><th>Type</th><th>Status</th><th>Processed</th><th>Failed</th><th>Failure Report</th></tr></thead>
                        <tbody>
                            @forelse($imports as $log)
                                <tr>
                                    <td>{{ $log->id }}</td>
                                    <td>{{ $log->filename }}</td>
                                    <td>{{ $log->type }}</td>
                                    <td>{{ $log->status }}</td>
                                    <td>{{ $log->rows_processed }}</td>
                                    <td>{{ $log->rows_failed }}</td>
                                    <td>
                                        @if(!empty($log->failure_report))
                                            <ul class="ie-failure-list">
                                                @foreach(array_slice($log->failure_report, 0, 3) as $failure)
                                                    <li>{{ $failure['type'] ?? 'error' }}: {{ $failure['message'] ?? '' }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <span class="ie-muted">No failures logged</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7">No import logs yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div style="margin-top:12px;">{{ $imports->appends(['section' => 'logs'])->links() }}</div>
                </div>
            </div>

            <div class="ie-card">
                <div class="ie-head">
                    <div>
                        <div class="ie-head-title">Recent Export Logs</div>
                        <div class="ie-head-note">Review completed files and retrieve download links.</div>
                    </div>
                    <span class="ie-pill">Exports</span>
                </div>
                <div class="ie-body ie-table-wrap">
                    <table class="ie-table">
                        <thead><tr><th>ID</th><th>File</th><th>Type</th><th>Format</th><th>Records</th><th>Status</th><th>Completed</th><th>Download</th></tr></thead>
                        <tbody>
                            @forelse($exports as $log)
                                <tr>
                                    <td>{{ $log->id }}</td>
                                    <td>{{ $log->filename }}</td>
                                    <td>{{ $log->type }}</td>
                                    <td>{{ strtoupper($log->format) }}</td>
                                    <td>{{ $log->total_records ?? '—' }}</td>
                                    <td>{{ $log->status }}</td>
                                    <td>{{ $log->completed_at?->format('Y-m-d H:i') }}</td>
                                    <td>
                                        @if($log->download_path)
                                            <a class="ie-btn-link" href="{{ route('admin.import-export.download', $log) }}">Download</a>
                                        @else
                                            <span class="ie-muted">Pending</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8">No export logs yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div style="margin-top:12px;">{{ $exports->appends(['section' => 'logs'])->links() }}</div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('bookSearchInput');
        const bookRows = Array.from(document.querySelectorAll('#bookPickerList .ie-book-option'));
        const selectedCount = document.getElementById('selectedBookCount');

        function refreshCount() {
            if (selectedCount) {
                selectedCount.textContent = document.querySelectorAll('.book-checkbox:checked').length;
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const term = this.value.trim().toLowerCase();
                bookRows.forEach((row) => {
                    const haystack = row.getAttribute('data-book-search') || '';
                    row.style.display = term === '' || haystack.includes(term) ? 'flex' : 'none';
                });
            });
        }

        document.querySelectorAll('.book-checkbox').forEach((checkbox) => {
            checkbox.addEventListener('change', refreshCount);
        });

        refreshCount();
    });
</script>
@endpush
