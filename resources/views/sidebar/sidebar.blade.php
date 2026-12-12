<nav class="pc-sidebar">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="../dashboard/index.html" class="b-brand text-primary">
                <span style="font-size: 18px; font-weight: bold;padding-left: 20px;">HEXAS ZINDABAZER</span>
            </a>
        </div>

        <div class="navbar-content">
            <ul class="pc-navbar">

                {{-- ✅ Admin + Teacher only (student bypass fixed) --}}
                @if (auth()->user()->role == 'admin' || auth()->user()->role == 'teacher')
                    <li class="pc-item">
                        <a href="{{ route('frontend.exam_module_others') }}" target="_blank" class="pc-link"
                            style="font-weight: bold; color: #1a73e8;">
                            <span class="pc-micon"><i class="ph-duotone ph-arrow-right"></i></span>
                            <span class="pc-mtext">Student Practice Tests</span>
                        </a>
                        <a href="{{ route('hicu_homework_registration') }}" target="_blank" class="pc-link"
                            style="font-weight: bold; color: #1a73e8;">
                            <span class="pc-micon"><i class="ph-duotone ph-arrow-right"></i></span>
                            <span class="pc-mtext">Hicu Student Registration</span>
                        </a>
                    </li>
                @endif

                {{-- ✅ Admin + Teacher only --}}
                @if (auth()->user()->role == 'admin' || auth()->user()->role == 'teacher')
                    <li class="pc-item pc-hasmenu">
                        <a href="javascript:void(0);" class="pc-link">
                            <span class="pc-micon"><i class="ph-duotone ph-book-open"></i></span>
                            <span class="pc-mtext">Day Wise Student Result</span>
                            <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                        </a>
                        <ul class="pc-submenu">
                            <li class="pc-item">
                                <a href="{{ route('day_wise_result.day_wise') }}" class="pc-link">
                                    <span class="pc-mtext">All Test Result</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                {{-- ✅ Admin only --}}
                @if (auth()->user()->role == 'admin')
                    <li class="pc-item pc-hasmenu">
                        <a href="javascript:void(0);" class="pc-link">
                            <span class="pc-micon"><i class="ph-duotone ph-trash"></i></span>
                            <span class="pc-mtext">Trash & Cleanup</span>
                            <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                        </a>
                        <ul class="pc-submenu">
                            <li class="pc-item">
                                <a href="{{ route('day_wise_result.expired_result_list') }}" class="pc-link">
                                    <span class="pc-mtext">Delete Old Results (30 Days)</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                {{-- ✅ Admin only (was commented out — this was the bypass) --}}
                @if (auth()->user()->role == 'admin' || auth()->user()->role == 'teacher')
                    <li class="pc-item pc-hasmenu">
                        <a href="javascript:void(0);" class="pc-link">
                            <span class="pc-micon"><i class="ph-duotone ph-book-open"></i></span>
                            <span class="pc-mtext">Day Wise Module Assign</span>
                            <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                        </a>
                        <ul class="pc-submenu">
                            <li class="pc-item">
                                <a href="{{ route('day_wise_module.day_wise_assign_module') }}" class="pc-link">
                                    <span class="pc-mtext">Day Wise Module Assign</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                {{-- ✅ Admin only --}}
                @if (auth()->user()->role == 'admin')
                    <li class="pc-item pc-hasmenu">
                        <a href="javascript:void(0);" class="pc-link">
                            <span class="pc-micon"><i class="ph-duotone ph-book-open"></i></span>
                            <span class="pc-mtext">Writing Modules Type</span>
                            <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                        </a>
                        <ul class="pc-submenu">
                            <li class="pc-item">
                                <a href="{{ route('writing_module_type.type_list') }}" class="pc-link">
                                    <span class="pc-mtext">Add Writing Module Type</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                {{-- ✅ Admin only --}}
                @if (auth()->user()->role == 'admin')
                    <li class="pc-item pc-hasmenu">
                        <a href="javascript:void(0);" class="pc-link">
                            <span class="pc-micon"><i class="ph-duotone ph-book-open"></i></span>
                            <span class="pc-mtext">Listening Modules</span>
                            <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                        </a>
                        <ul class="pc-submenu">
                            <li class="pc-item">
                                <a href="{{ route('listening_module.list') }}" class="pc-link">
                                    <span class="pc-mtext">Add Listening Module</span>
                                </a>
                            </li>
                            <li class="pc-item">
                                <a href="{{ route('listening_answer_module.create') }}" class="pc-link">
                                    <span class="pc-mtext">Add Listening Answer</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                {{-- ✅ Admin + Teacher only --}}
                @if (auth()->user()->role == 'admin' || auth()->user()->role == 'teacher')
                    <li class="pc-item pc-hasmenu">
                        <a href="javascript:void(0);" class="pc-link">
                            <span class="pc-micon"><i class="ph-duotone ph-book-open"></i></span>
                            <span class="pc-mtext">Speaking Modules</span>
                            <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                        </a>
                        <ul class="pc-submenu">
                            <li class="pc-item">
                                <a href="{{ route('speaking_module.list') }}" class="pc-link">
                                    <span class="pc-mtext">Add Speaking Module</span>
                                </a>
                            </li>
                            <li class="pc-item">
                                <a href="{{ route('speaking_module.speaking_question') }}" class="pc-link">
                                    <span class="pc-mtext">Add Speaking Question</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                {{-- ✅ Admin only --}}
                @if (auth()->user()->role == 'admin')
                    <li class="pc-item pc-hasmenu">
                        <a href="javascript:void(0);" class="pc-link">
                            <span class="pc-micon"><i class="ph-duotone ph-book-open"></i></span>
                            <span class="pc-mtext">Reading Modules</span>
                            <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                        </a>
                        <ul class="pc-submenu">
                            <li class="pc-item">
                                <a href="{{ route('reading_module.list') }}" class="pc-link">
                                    <span class="pc-mtext">Add Reading Module</span>
                                </a>
                            </li>
                            <li class="pc-item">
                                <a href="{{ route('reading_answer_module.create') }}" class="pc-link">
                                    <span class="pc-mtext">Add Reading Answer</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                {{-- ✅ Admin + Teacher only --}}
                @if (auth()->user()->role == 'admin' || auth()->user()->role == 'teacher')
                    <li class="pc-item pc-hasmenu">
                        <a href="javascript:void(0);" class="pc-link">
                            <span class="pc-micon"><i class="ph-duotone ph-book-open"></i></span>
                            <span class="pc-mtext">Writing Modules</span>
                            <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                        </a>
                        <ul class="pc-submenu">
                            <li class="pc-item">
                                <a href="{{ route('writing_module.list') }}" class="pc-link">
                                    <span class="pc-mtext">Add Writing Module</span>
                                </a>
                            </li>
                            <li class="pc-item">
                                <a href="{{ route('writing_question_module.list') }}" class="pc-link">
                                    <span class="pc-mtext">Add Writing Question</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif
              
                {{-- ✅ Admin only --}}
                @if (auth()->user()->role == 'admin')
                    <li class="pc-item pc-hasmenu">
                        <a href="javascript:void(0);" class="pc-link">
                            <span class="pc-micon"><i class="ph-duotone ph-book-open"></i></span>
                            <span class="pc-mtext">Teacher Register</span>
                            <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                        </a>
                        <ul class="pc-submenu">
                            <li class="pc-item">
                                <a href="{{ route('teacher_module.index') }}" class="pc-link">
                                    <span class="pc-mtext">Teacher List</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                {{-- ✅ Admin + Teacher only --}}
                @if (auth()->user()->role == 'admin' || auth()->user()->role == 'teacher')
                    <li class="pc-item pc-hasmenu">
                        <a href="javascript:void(0);" class="pc-link">
                            <span class="pc-micon"><i class="ph-duotone ph-book-open"></i></span>
                            <span class="pc-mtext">Student Enrollment</span>
                            <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                        </a>
                        <ul class="pc-submenu">
                            <li class="pc-item">
                                <a href="{{ route('batch_module.list') }}" class="pc-link">
                                    <span class="pc-mtext">Student Batch List</span>
                                </a>
                            </li>
                            <li class="pc-item">
                                <a href="{{ route('student_module.list') }}" class="pc-link">
                                    <span class="pc-mtext">Student List</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif


            </ul>
        </div>

        <div class="card pc-user-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <img src="../assets/images/user/profile.png" alt="user-image"
                            class="user-avtar wid-45 rounded-circle" />
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="dropdown">
                            <a href="#" class="arrow-none dropdown-toggle" data-bs-toggle="dropdown"
                                aria-expanded="false" data-bs-offset="0,20">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1 me-2">
                                        <h6 class="mb-0">{{ auth()->user()->name }}</h6>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div class="btn btn-icon btn-link-secondary avtar">
                                            <i class="ph-duotone ph-sign-out"
                                                style="font-size: 22px; font-weight:bold;"></i>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <div class="dropdown-menu">
                                <ul>
                                    <li>
                                        <a class="pc-user-links" href="{{ route('logout') }}"
                                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            <i class="ph-duotone ph-power"></i>
                                            <span>Logout</span>
                                            <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                                class="d-none">
                                                @csrf
                                            </form>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</nav>
