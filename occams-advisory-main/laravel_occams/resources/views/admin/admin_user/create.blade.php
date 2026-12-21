@extends('layouts.admin_layout2')

@section('top_css')
    <style>
        .admin-user-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 28px;
            align-items: start;
        }

        .admin-section-lane {
            width: 100%;
        }

        .admin-section-lane--form {
            max-width: 100%;
        }

        .admin-section-lane--directory {
            max-width: 100%;
        }

        .admin-panel-shell {
            position: relative;
        }

        .admin-panel-shell::before {
            content: "";
            position: absolute;
            inset: 16px 18px auto auto;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(244, 123, 57, 0.16) 0%, transparent 68%);
            pointer-events: none;
            filter: blur(6px);
        }

        .admin-panel-note {
            color: var(--brand-card-muted);
            font-size: 15px;
            line-height: 1.65;
            max-width: 640px;
            margin-bottom: 0;
        }

        .admin-panel-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.04);
            color: #aec0d6;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .admin-form-grid {
            display: grid;
            gap: 22px;
            margin-top: 34px;
        }

        .admin-form-layout {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
            align-items: start;
        }

        .admin-form-section {
            display: grid;
            gap: 16px;
            padding: 20px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.028);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.03);
        }

        .admin-form-section__title {
            color: #f1f5fb;
            font-size: 20px;
            font-weight: 500;
            margin: 0;
        }

        .admin-form-section__desc {
            color: #8fa0b6;
            font-size: 13px;
            line-height: 1.6;
            margin: 0;
        }

        .admin-form-control {
            width: 100%;
            min-height: 48px;
            border-radius: 8px;
            border: 0.5px solid var(--color-border-secondary);
            background: rgba(255, 255, 255, 0.04);
            color: #f3f7fb;
            padding: 9px 13px;
            font-size: 14px;
            transition: border-color 0.22s ease, box-shadow 0.22s ease, background 0.22s ease;
        }

        .admin-form-control::placeholder {
            color: #8ea0b7;
        }

        .admin-form-control:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.055);
            border-color: rgba(240, 112, 48, 0.5);
            box-shadow: 0 0 0 3px rgba(240, 112, 48, 0.10);
        }

        .admin-form-label {
            color: var(--color-text-tertiary);
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin: 0 0 5px;
        }

        .admin-create-btn {
            min-height: 60px;
            justify-content: center;
            border-radius: 20px;
            font-size: 18px;
            margin-top: 6px;
            box-shadow: 0 18px 34px rgba(244, 123, 57, 0.18);
            min-width: 240px;
        }

        .admin-table-wrap {
            margin-top: 30px;
        }

        .admin-directory-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-top: 24px;
            margin-bottom: 12px;
        }

        .admin-directory-search {
            position: relative;
            width: min(320px, 100%);
        }

        .admin-directory-search i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #7f94ad;
            font-size: 14px;
            pointer-events: none;
        }

        .admin-directory-search input {
            width: 100%;
            height: 52px;
            padding: 0 18px 0 46px;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.07);
            background: rgba(255, 255, 255, 0.03);
            color: #f4f7fb;
            transition: border-color 0.22s ease, box-shadow 0.22s ease, background 0.22s ease;
        }

        .admin-directory-search input::placeholder {
            color: #8397b0;
        }

        .admin-directory-search input:focus {
            outline: none;
            border-color: rgba(244, 123, 57, 0.28);
            background: rgba(255, 255, 255, 0.045);
            box-shadow: 0 0 0 4px rgba(244, 123, 57, 0.08);
        }

        .admin-users-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .admin-form-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-top: 4px;
        }

        .admin-form-helper {
            color: #8ea2bb;
            font-size: 13px;
            line-height: 1.6;
            max-width: 430px;
            margin: 0;
        }

        .admin-icon-btn {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, 0.06);
            background: rgba(255, 255, 255, 0.035);
            color: #d8e4f2;
            transition: transform 0.22s ease, border-color 0.22s ease, background 0.22s ease, color 0.22s ease, box-shadow 0.22s ease;
        }

        .admin-icon-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 24px rgba(0, 0, 0, 0.16);
        }

        .admin-icon-btn--edit:hover {
            background: rgba(255, 255, 255, 0.10);
            border-color: rgba(255, 255, 255, 0.08);
            color: #ffffff;
        }

        .admin-icon-btn--delete:hover {
            background: rgba(244, 123, 57, 0.10);
            border-color: rgba(244, 123, 57, 0.22);
            color: #ffb183;
        }

        .admin-name-cell {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .admin-avatar {
            width: 46px;
            height: 46px;
            border-radius: 15px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(240, 112, 48, 0.14);
            color: #f7c2a5;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 0.03em;
            flex-shrink: 0;
        }

        .admin-name-copy {
            display: grid;
            gap: 6px;
        }

        .admin-name-copy strong {
            color: #f3f7fb;
            font-size: 17px;
            font-weight: 700;
        }

        .admin-name-copy span,
        .admin-email-cell {
            color: #91a5be;
            font-size: 13px;
            line-height: 1.55;
        }

        .admin-directory-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 18px;
            margin-bottom: 8px;
        }

        .admin-directory-meta {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .admin-count-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(244, 123, 57, 0.1);
            color: #ffc39f;
            font-size: 13px;
            font-weight: 700;
        }

        .admin-count-pill strong {
            color: #fff;
            font-size: 15px;
        }

        .admin-role-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.01em;
        }

        .admin-role-badge--full {
            background: rgba(244, 123, 57, 0.12);
            color: #ffc39f;
        }

        .admin-role-badge--partial {
            background: rgba(240, 112, 48, 0.08);
            color: #f0b18a;
        }

        .admin-role-badge--read {
            background: rgba(255, 255, 255, 0.07);
            color: #c6d6e6;
        }

        .admin-role-badge--none {
            background: rgba(255, 255, 255, 0.05);
            color: #92a5bc;
        }

        .admin-directory-row {
            transition: background 0.22s ease, transform 0.22s ease;
        }

        .admin-directory-row:hover {
            background: rgba(255, 255, 255, 0.02);
        }

        .admin-directory-row.is-hidden {
            display: none;
        }

        .admin-empty-state {
            padding: 48px 20px;
            text-align: center;
            color: #93a6bc;
        }

        .admin-empty-state i {
            font-size: 28px;
            color: #f47b39;
            margin-bottom: 14px;
        }

        .admin-modal {
            padding: 18px;
        }

        .admin-modal.show {
            display: flex !important;
            align-items: center;
            justify-content: center;
        }

        .admin-modal .modal-dialog {
            width: min(620px, calc(100vw - 36px));
            max-width: 620px;
            margin: 0 auto;
        }

        .admin-modal .modal-content {
            background: linear-gradient(180deg, rgba(24, 31, 42, 0.99) 0%, rgba(18, 24, 34, 1) 100%);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.42);
        }

        .admin-modal .modal-header {
            border: 0;
            padding: 20px 22px 14px;
            background: rgba(255, 255, 255, 0.025);
            align-items: center;
        }

        .admin-modal .modal-title {
            color: #f4f7fb;
            font-size: 22px;
            font-weight: 700;
            line-height: 1.2;
            margin: 0;
        }

        .admin-modal .close {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.06);
            color: #f4f7fb;
            opacity: 1;
            text-shadow: none;
            transition: background 0.22s ease, transform 0.22s ease, color 0.22s ease;
            border: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .admin-modal .close:hover {
            background: rgba(244, 123, 57, 0.14);
            color: #ffcca9;
            transform: translateY(-1px);
        }

        .admin-modal .modal-body {
            padding: 18px 22px 22px;
            max-height: 78vh;
            overflow-y: auto;
        }

        .admin-modal-subtitle {
            color: #97abc3;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 16px;
        }

        .admin-modal-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 2px;
        }

        .admin-modal .admin-form-grid {
            margin-top: 0;
            gap: 16px;
        }

        .admin-modal .admin-form-section {
            padding: 16px;
            border-radius: 18px;
            gap: 12px;
            background: rgba(255, 255, 255, 0.025);
        }

        .admin-modal .admin-form-control {
            min-height: 54px;
        }

        .admin-modal .admin-panel-kicker {
            margin-bottom: 8px;
            padding: 7px 10px;
            font-size: 10px;
        }

        @media (max-width: 992px) {
            .admin-directory-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .admin-form-layout {
                grid-template-columns: 1fr;
            }

            .admin-directory-search {
                width: 100%;
            }
        }

        @media (max-width: 767px) {
            .admin-modal .modal-dialog {
                width: calc(100vw - 20px);
            }

            .admin-modal .modal-header,
            .admin-modal .modal-body {
                padding-left: 18px;
                padding-right: 18px;
            }

            .admin-modal .modal-title {
                font-size: 20px;
            }
        }

        .modal-content {
            top: 50% !important;
        }
    </style>
@endsection

@section('content')
    <div class="main_content_iner">
        <div class="container-fluid p-0">
            <div class="admin-user-grid">
                <div class="admin-section-lane admin-section-lane--form">
                    <div class="white_card card_height_100 mb_30">
                        <div class="white_card_header">
                            <div class="box_header m-0">
                                <img src="img/icon/White/ProfileWhite.svg" class="page-title-img" alt="">
                                <h4>Add Admin User</h4>
                            </div>
                        </div>
                        <div class="white_card_body admin-panel-shell">
                            <div>
                                <span class="admin-panel-kicker">
                                    <i class="fas fa-user-plus"></i>
                                    Team Access
                                </span>
                                <h2 class="brand-section-title">Create Team Access</h2>
                                <p class="admin-panel-note">Add internal staff with the right permission level for
                                    publishing, review, and full administrative ownership.</p>
                            </div>

                            <form id="form" class="admin-form-grid">
                                @csrf

                                <div class="admin-form-layout">
                                    <div class="admin-form-section">
                                        <div>
                                            <h3 class="admin-form-section__title">Identity</h3>
                                            <p class="admin-form-section__desc">Set the person’s core details for login and
                                                internal identification.</p>
                                        </div>

                                        <div>
                                            <p class="admin-form-label">Full Name</p>
                                            <input class="admin-form-control" type="text" name="name"
                                                placeholder="Full name" required>
                                        </div>

                                        <div>
                                            <p class="admin-form-label">Email Address</p>
                                            <input class="admin-form-control" type="email" name="email"
                                                placeholder="name@company.com" required>
                                        </div>
                                    </div>

                                    <div class="admin-form-section">
                                        <div>
                                            <h3 class="admin-form-section__title">Access</h3>
                                            <p class="admin-form-section__desc">Choose the right permission level and create
                                                a secure password for first access.</p>
                                        </div>

                                        <div>
                                            <p class="admin-form-label">Role</p>
                                            <select class="admin-form-control" name="role" required>
                                                <option value="">Select role</option>
                                                @foreach ($roles as $role)
                                                    <option value="{{ $role['name'] }}">{{ $role['name'] }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div>
                                            <p class="admin-form-label">Password</p>
                                            <input class="admin-form-control" type="password" name="password"
                                                placeholder="Create a secure password" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="admin-form-actions">
                                    <p class="admin-form-helper">Use this section only for internal team access. Role
                                        changes can be updated later from the directory below without recreating the
                                        account.</p>
                                    <button type="submit" class="brand-btn admin-create-btn">Create Admin User</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="admin-section-lane admin-section-lane--directory">
                    <div class="white_card card_height_100 mb_30">
                        <div class="white_card_header">
                            <div class="box_header m-0">
                                <img src="img/icon/White/ProfileWhite.svg" class="page-title-img" alt="">
                                <h4>Admin Users</h4>
                            </div>
                        </div>
                        <div class="white_card_body admin-panel-shell">
                            <div class="admin-directory-header">
                                <div>
                                    <span class="admin-panel-kicker">
                                        <i class="fas fa-shield-halved"></i>
                                        Admin Directory
                                    </span>
                                    <h2 class="brand-section-title">Access Directory</h2>
                                    <p class="admin-panel-note">Review every internal admin account, adjust permission
                                        levels, and remove access cleanly when responsibilities change.</p>
                                </div>
                                <div class="admin-directory-meta">
                                    <span class="admin-count-pill">
                                        <i class="fas fa-users"></i>
                                        <strong>{{ $users->count() }}</strong> Admins
                                    </span>
                                </div>
                            </div>

                            <div class="admin-directory-toolbar">
                                <p class="admin-panel-note mb-0">Clean visibility into who has access, what role they hold,
                                    and when to adjust permissions.</p>
                                <label class="admin-directory-search">
                                    <i class="fas fa-search"></i>
                                    <input id="adminDirectorySearch" type="text"
                                        placeholder="Search by name, email, or role">
                                </label>
                            </div>

                            <div class="admin-table-wrap table-responsive">
                                <table class="brand-table">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th class="text-right">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($users as $user)
                                            @php
                                                $roleName = $user->getRoleNames()[0] ?? 'No Role';
                                                $roleClass = 'admin-role-badge--none';

                                                if ($roleName === 'Full Access') {
                                                    $roleClass = 'admin-role-badge--full';
                                                } elseif ($roleName === 'Partial Access') {
                                                    $roleClass = 'admin-role-badge--partial';
                                                } elseif ($roleName === 'Read') {
                                                    $roleClass = 'admin-role-badge--read';
                                                }
                                            @endphp
                                            <tr class="admin-directory-row">
                                                <td>
                                                    <div class="admin-name-cell">
                                                        <span
                                                            class="admin-avatar">{{ strtoupper(substr($user['name'], 0, 1)) }}</span>
                                                        <div class="admin-name-copy">
                                                            <strong>{{ $user['name'] }}</strong>
                                                            <span>Internal dashboard user</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="admin-email-cell">{{ $user['email'] }}</td>
                                                <td>
                                                    <span
                                                        class="admin-role-badge {{ $roleClass }}">{{ $roleName }}</span>
                                                </td>
                                                <td>
                                                    <div class="admin-users-actions">
                                                        <button type="button"
                                                            class="admin-icon-btn admin-icon-btn--edit js-open-edit-admin"
                                                            data-id="{{ $user['id'] }}" data-name="{{ $user['name'] }}"
                                                            data-email="{{ $user['email'] }}"
                                                            data-role="{{ $user->getRoleNames()[0] ?? '' }}"
                                                            title="Edit Admin">
                                                            <i class="fa fa-pencil-alt"></i>
                                                        </button>
                                                        <button type="button"
                                                            class="admin-icon-btn admin-icon-btn--delete js-delete-admin"
                                                            data-url="{{ route('admin.admin-users.destroy', $user['id']) }}"
                                                            data-name="{{ $user['name'] }}" title="Delete Admin">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4">
                                                    <div class="admin-empty-state">
                                                        <i class="fas fa-user-shield"></i>
                                                        <div>No admin users found yet.</div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade admin-modal" id="editAdminModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <span class="admin-panel-kicker mb-2">
                            <i class="fas fa-pen-to-square"></i>
                            Edit Access
                        </span>
                        <h5 class="modal-title">Edit Admin User</h5>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p class="admin-modal-subtitle">Update permission level for this admin account without changing the
                        core identity fields.</p>

                    <form id="editAdminForm" class="admin-form-grid">
                        @csrf
                        @method('PATCH')

                        <div class="admin-form-section">
                            <div>
                                <h3 class="admin-form-section__title">Account Details</h3>
                                <p class="admin-form-section__desc">Review the existing admin identity, then update only
                                    the access role.</p>
                            </div>

                            <div>
                                <p class="admin-form-label">Full Name</p>
                                <input id="editAdminName" class="admin-form-control" type="text" disabled>
                            </div>

                            <div>
                                <p class="admin-form-label">Role</p>
                                <select id="editAdminRole" class="admin-form-control" name="role" required>
                                    <option value="">Select role</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role['name'] }}">{{ $role['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <p class="admin-form-label">Email Address</p>
                                <input id="editAdminEmail" class="admin-form-control" type="text" disabled>
                            </div>
                        </div>

                        <div class="admin-modal-footer">
                            <button type="button" class="brand-btn-outline" data-dismiss="modal">Close</button>
                            <button type="submit" class="brand-btn">Update Admin User</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop

@push('bottom_script')
    <script>
        $('#form').submit(function(event) {
            event.preventDefault();

            const form = $(this);
            const formData = new FormData(form[0]);

            $.ajax({
                type: 'POST',
                url: '{{ route('admin.admin-users.store') }}',
                data: formData,
                processData: false,
                contentType: false,
                success: function() {
                    location.reload();
                },
                error: function(error) {
                    if (error.status === 422) {
                        errorSwal(error.responseJSON.message || 'Validation failed.');
                    } else {
                        errorSwal('Something went wrong!');
                    }
                }
            });
        });

        $('#adminDirectorySearch').on('input', function() {
            const query = $(this).val().toLowerCase().trim();

            $('.admin-directory-row').each(function() {
                const text = $(this).text().toLowerCase();
                $(this).toggleClass('is-hidden', query.length > 0 && !text.includes(query));
            });
        });

        $('.js-open-edit-admin').on('click', function() {
            const adminId = $(this).data('id');
            const adminName = $(this).data('name');
            const adminEmail = $(this).data('email');
            const adminRole = $(this).data('role');
            const updateUrl = '{{ route('admin.admin-users.update', ':id') }}'.replace(':id', adminId);

            $('#editAdminName').val(adminName);
            $('#editAdminEmail').val(adminEmail);
            $('#editAdminRole').val(adminRole);
            $('#editAdminForm').attr('action', updateUrl);
            $('#editAdminModal').modal('show');
        });

        $('#editAdminForm').submit(function(event) {
            event.preventDefault();

            const form = $(this);
            const formData = new FormData(form[0]);

            $.ajax({
                type: 'POST',
                url: form.attr('action'),
                data: formData,
                processData: false,
                contentType: false,
                success: function() {
                    $('#editAdminModal').modal('hide');
                    location.reload();
                },
                error: function(error) {
                    if (error.status === 422) {
                        errorSwal(error.responseJSON.message || 'Validation failed.');
                    } else {
                        errorSwal('Something went wrong!');
                    }
                }
            });
        });

        $('.js-delete-admin').on('click', function() {
            const url = $(this).data('url');
            const name = $(this).data('name');

            Swal.fire({
                title: 'Delete admin user?',
                text: 'This will remove dashboard access for ' + name + '.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#F47B39',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Delete'
            }).then((result) => {
                if (!result.isConfirmed) {
                    return;
                }

                $.ajax({
                    url: url,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        successSwal(response.message || 'Admin deleted successfully.');
                        window.setTimeout(function() {
                            location.reload();
                        }, 700);
                    },
                    error: function(xhr) {
                        errorSwal(xhr.responseJSON?.message || 'Unable to delete admin user.');
                    }
                });
            });
        });
    </script>
@endpush
