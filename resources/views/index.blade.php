<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Учебный процесс</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg: #f8fafc; --white: #ffffff; --text: #1e293b;
            --text-muted: #64748b; --border: #e2e8f0;
            --primary: #3b82f6; --primary-light: #eff6ff;
            --success: #10b981; --danger: #ef4444; --warning: #f59e0b;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
        body { background-color: var(--bg); color: var(--text); min-height: 100vh; display: flex; flex-direction: column; animation: fadeInPage 0.6s ease-out forwards; }
        input, select { outline: none; }
        
        @keyframes fadeInPage { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        /* Публичная часть */
        .public-header { background: var(--white); border-bottom: 1px solid var(--border); padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; }
        .public-logo { font-size: 20px; font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 10px; }
        .btn-login { padding: 10px 24px; background: var(--primary); color: white; border: none; border-radius: 6px; font-size: 14px; font-weight: 500; cursor: pointer; transition: all 0.3s ease; }
        .btn-login:hover { background: #2563eb; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); }
        .public-main { padding: 60px 40px; max-width: 1200px; margin: 0 auto; width: 100%; flex: 1; display: flex; flex-direction: column; justify-content: center; }
        .hero-section { text-align: center; margin-bottom: 60px; }
        .hero-section h1 { font-size: 36px; font-weight: 700; margin-bottom: 16px; color: var(--text); }
        .hero-section p { font-size: 18px; color: var(--text-muted); max-width: 600px; margin: 0 auto; }
        
        .public-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; max-width: 900px; margin: 0 auto; width: 100%; }
        .public-stat-card { background: var(--white); border: 1px solid var(--border); border-radius: 12px; padding: 30px; text-align: center; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .public-stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.05); border-color: var(--primary-light); }
        .public-stat-card i { font-size: 32px; color: var(--primary); margin-bottom: 16px; transition: transform 0.3s; }
        .public-stat-card:hover i { transform: scale(1.1); }
        .public-stat-card h3 { font-size: 32px; font-weight: 700; margin-bottom: 8px; }
        .public-stat-card p { color: var(--text-muted); font-size: 15px; }

        /* Модальные окна */
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.5); display: none; justify-content: center; align-items: center; z-index: 1000; backdrop-filter: blur(4px); transition: opacity 0.3s; }
        .modal-overlay.active { display: flex; animation: fadeInModal 0.3s ease-out forwards; }
        @keyframes fadeInModal { from { opacity: 0; } to { opacity: 1; } }
        .modal-box { background: var(--white); padding: 40px; border-radius: 12px; width: 100%; max-width: 420px; position: relative; transform: translateY(20px); animation: slideUpModal 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards; }
        @keyframes slideUpModal { to { transform: translateY(0); } }
        .modal-close { position: absolute; top: 20px; right: 20px; cursor: pointer; color: var(--text-muted); font-size: 20px; transition: 0.2s; }
        .modal-close:hover { color: var(--danger); transform: rotate(90deg); }
        .modal-box h2 { font-size: 24px; font-weight: 600; margin-bottom: 24px; text-align: center; }
        .modal-box input, .modal-box select { width: 100%; padding: 12px 16px; border: 1px solid var(--border); border-radius: 6px; font-size: 14px; margin-bottom: 16px; background: var(--white); transition: 0.3s; }
        .modal-box input:focus, .modal-box select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px var(--primary-light); }
        .modal-btn { width: 100%; padding: 12px; background: var(--primary); color: white; border: none; border-radius: 6px; font-size: 14px; font-weight: 500; cursor: pointer; margin-bottom: 16px; transition: 0.3s; }
        .modal-btn:hover { background: #2563eb; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); }

        /* Рабочая область */
        #app { display: none; width: 100%; min-height: 100vh; }
        .sidebar { width: 240px; background: var(--white); border-right: 1px solid var(--border); padding: 24px 16px; display: flex; flex-direction: column; position: fixed; height: 100vh; overflow-y: auto; }
        .logo { font-size: 18px; font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 10px; margin-bottom: 32px; padding-left: 8px; }
        
        .menu { list-style: none; display: flex; flex-direction: column; gap: 4px; }
        .menu li a { display: flex; align-items: center; gap: 12px; padding: 10px 12px; text-decoration: none; color: var(--text-muted); font-size: 14px; font-weight: 500; border-radius: 6px; transition: all 0.2s ease; cursor: pointer; position: relative; overflow: hidden; }
        .menu li a:hover { background: var(--bg); color: var(--text); transform: translateX(4px); }
        .menu li a.active { background: var(--primary-light); color: var(--primary); }
        .menu li a.active::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background: var(--primary); border-radius: 0 4px 4px 0; animation: slideInLeft 0.3s ease-out; }
        @keyframes slideInLeft { from { transform: scaleY(0); } to { transform: scaleY(1); } }

        .logout { margin-top: auto; border-top: 1px solid var(--border); padding-top: 16px; }
        .logout a { display: flex; align-items: center; gap: 12px; padding: 10px 12px; text-decoration: none; color: var(--danger); font-size: 14px; font-weight: 500; border-radius: 6px; cursor: pointer; transition: 0.2s; }
        .logout a:hover { background: #fef2f2; transform: translateX(4px); }

        .main { margin-left: 240px; padding: 40px; width: calc(100% - 240px); max-width: 1200px; }
        
        .page { display: none; }
        .page.active { display: block; animation: fadeInPage 0.4s ease-out; }
        .page-header { margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; }
        .page-header h1 { font-size: 24px; font-weight: 600; color: var(--text); }
        
        .grid-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .card { background: var(--white); border: 1px solid var(--border); border-radius: 10px; padding: 20px; transition: all 0.3s ease; }
        .card:hover { transform: translateY(-4px); box-shadow: 0 8px 20px rgba(0,0,0,0.04); }
        .card-title { font-size: 13px; color: var(--text-muted); margin-bottom: 8px; font-weight: 500; }
        .card-value { font-size: 24px; font-weight: 600; }
        .card-icon { width: 40px; height: 40px; border-radius: 8px; display: flex; justify-content: center; align-items: center; font-size: 18px; margin-bottom: 12px; transition: transform 0.3s; }
        .card:hover .card-icon { transform: scale(1.1) rotate(5deg); }
        .bg-blue { background: #eff6ff; color: #3b82f6; }
        .bg-green { background: #ecfdf5; color: #10b981; }
        .bg-orange { background: #fffbeb; color: #f59e0b; }
        
        .table-box { background: var(--white); border: 1px solid var(--border); border-radius: 10px; overflow: hidden; padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 12px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; padding-bottom: 12px; border-bottom: 1px solid var(--border); }
        td { padding: 14px 0; font-size: 14px; border-bottom: 1px solid var(--border); transition: background 0.2s; }
        tr:hover td { background: var(--bg); }
        tr:last-child td { border-bottom: none; }
        
        .badge { font-size: 13px; font-weight: 600; padding: 4px 10px; border-radius: 6px; display: inline-block; transition: transform 0.2s; }
        .badge:hover { transform: scale(1.1); }
        .badge-5 { background: #d1fae5; color: #065f46; }
        .badge-4 { background: #dbeafe; color: #1e40af; }
        .badge-3 { background: #fef3c7; color: #92400e; }
        .badge-2 { background: #fee2e2; color: #991b1b; }
        
        .btn { padding: 10px 16px; border-radius: 6px; font-size: 14px; font-weight: 500; cursor: pointer; border: none; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s ease; }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: #2563eb; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); }
        .btn-outline { background: transparent; border: 1px solid var(--border); color: var(--text); }
        .btn-outline:hover { background: var(--bg); border-color: var(--primary); color: var(--primary); }
        
        .grade-buttons { display: flex; gap: 6px; }
        .grade-btn { width: 32px; height: 32px; border-radius: 6px; border: 1px solid var(--border); background: var(--white); font-weight: 600; cursor: pointer; transition: all 0.15s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        .grade-btn:hover { border-color: var(--text-muted); transform: scale(1.15); }
        .grade-btn:active { transform: scale(0.95); }
        .grade-btn.active.good { background: #d1fae5; border-color: var(--success); color: #065f46; box-shadow: 0 0 10px rgba(16, 185, 129, 0.2); }
        .grade-btn.active.neutral { background: #fef3c7; border-color: var(--warning); color: #92400e; box-shadow: 0 0 10px rgba(245, 158, 11, 0.2); }
        .grade-btn.active.bad { background: #fee2e2; border-color: var(--danger); color: #991b1b; box-shadow: 0 0 10px rgba(239, 68, 68, 0.2); }
        
        .chart-bar { display: flex; align-items: flex-end; gap: 20px; height: 150px; margin-top: 20px; padding-bottom: 10px; border-bottom: 1px solid var(--border); }
        .bar { width: 40px; background: var(--primary); border-radius: 4px 4px 0 0; position: relative; transition: height 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        .bar:hover { filter: brightness(1.1); }
        .bar span { position: absolute; top: -20px; left: 50%; transform: translateX(-50%); font-size: 12px; color: var(--text-muted); }
        
        .teacher-only { display: inline-flex; }
        .student-view .teacher-only { display: none !important; }
        
        /* Стили для Toast */
        .toast-container { position: fixed; bottom: 20px; right: 20px; z-index: 9999; display: flex; flex-direction: column; gap: 10px; }
        .toast { background: var(--white); color: var(--text); padding: 14px 20px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); display: flex; align-items: center; gap: 12px; font-size: 14px; font-weight: 500; border-left: 4px solid var(--primary); animation: slideInRight 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards; }
        .toast.success { border-left-color: var(--success); }
        .toast.error { border-left-color: var(--danger); }
        .toast i { font-size: 18px; }
        .toast.success i { color: var(--success); }
        .toast.error i { color: var(--danger); }
        
        @keyframes slideInRight { from { transform: translateX(120%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        @keyframes fadeOut { from { opacity: 1; transform: translateX(0); } to { opacity: 0; transform: translateX(20px); } }

        @media print {
            .sidebar, .page-header button, .menu, .logout, select, .search-box { display: none !important; }
            .main { margin-left: 0; width: 100%; padding: 0; }
            .table-box { border: none; padding: 0; }
            th, td { border: 1px solid #000 !important; padding: 8px !important; }
        }
        @media (max-width: 768px) {
            .public-stats { grid-template-columns: 1fr; }
            .sidebar { width: 70px; padding: 20px 10px; }
            .logo span, .menu li a span, .logout a span { display: none; }
            .main { margin-left: 70px; width: calc(100% - 70px); padding: 20px; }
            .grid-cards { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <div id="public-home">
        <header class="public-header">
            <div class="public-logo">
                <img src="{{ asset('logo.png') }}" alt="logo" style="height: 32px; margin-right: 10px;"> 
                Учебный процесс
            </div>
            <button class="btn-login" onclick="openModal('login-modal')">Войти</button>
        </header>
        <main class="public-main">
            <div class="hero-section">
                <h1>Информационная система колледжа</h1>
                <p>Управление успеваемостью, посещаемостью и отчётностью в едином пространстве.</p>
            </div>
            <div class="public-stats">
                <div class="public-stat-card"><i class="fa-solid fa-user-graduate"></i><h3>5</h3><p>Студентов</p></div>
                <div class="public-stat-card"><i class="fa-solid fa-users"></i><h3>1</h3><p>Группа</p></div>
                <div class="public-stat-card"><i class="fa-solid fa-chalkboard-user"></i><h3>3</h3><p>Преподавателя</p></div>
            </div>
        </main>
    </div>

    <div id="login-modal" class="modal-overlay">
        <div class="modal-box">
            <i class="fa-solid fa-xmark modal-close" onclick="closeModal('login-modal')"></i>
            <h2>Вход</h2>
            <input type="text" id="login-input" placeholder="Логин" value="teacher">
            <input type="password" id="password-input" placeholder="Пароль" value="123">
            <button type="button" class="modal-btn" onclick="login()">Войти</button>
            <div style="font-size: 12px; color: var(--text-muted); text-align: center; margin-top: 10px;">
                * Введите <b>teacher</b> или <b>student</b> для разных ролей
            </div>
        </div>
    </div>

    <div id="app">
        <aside class="sidebar">
            <div class="logo">
                <img src="{{ asset('logo.png') }}" alt="logo" style="height: 32px; margin-right: 10px;"> 
                <span>Учебный процесс</span>
            </div>
            <ul class="menu">
                <li><a class="active" onclick="showPage('page-home', this)"><i class="fa-solid fa-house"></i> <span>Главная</span></a></li>
                <li><a onclick="showPage('page-students', this)"><i class="fa-solid fa-user"></i> <span>Студенты</span></a></li>
                <li><a onclick="showPage('page-groups', this)"><i class="fa-solid fa-users"></i> <span>Группы</span></a></li>
                <li><a onclick="showPage('page-teachers', this)"><i class="fa-solid fa-chalkboard-user"></i> <span>Преподаватели</span></a></li>
                <li><a onclick="showPage('page-disciplines', this)"><i class="fa-solid fa-book"></i> <span>Дисциплины</span></a></li>
                <li><a onclick="showPage('page-journal', this)"><i class="fa-solid fa-pen-to-square"></i> <span>Журнал</span></a></li>
                <li class="teacher-only"><a onclick="showPage('page-vedomost', this)"><i class="fa-solid fa-file-lines"></i> <span>Ведомости</span></a></li>
                <li><a onclick="showPage('page-attendance', this)"><i class="fa-solid fa-calendar-check"></i> <span>Посещаемость</span></a></li>
                <li><a onclick="showPage('page-reports', this)"><i class="fa-solid fa-chart-simple"></i> <span>Отчеты</span></a></li>
            </ul>
            <div class="logout"><a onclick="logout()"><i class="fa-solid fa-arrow-right-from-bracket"></i> <span>Выход</span></a></div>
        </aside>

        <main class="main">
            <!-- ГЛАВНАЯ -->
            <div id="page-home" class="page active">
                <div class="grid-cards">
                    <div class="card"><div class="card-icon bg-blue"><i class="fa-solid fa-user-graduate"></i></div><div class="card-title">Всего студентов</div><div class="card-value">5</div></div>
                    <div class="card"><div class="card-icon bg-green"><i class="fa-solid fa-users"></i></div><div class="card-title">Групп</div><div class="card-value">1</div></div>
                    <div class="card"><div class="card-icon bg-orange"><i class="fa-solid fa-triangle-exclamation"></i></div><div class="card-title">Задолженностей (2)</div><div class="card-value" id="countBad">0</div></div>
                </div>
                <div class="table-box">
                    <table>
                        <thead><tr><th>Студент</th><th>Группа</th><th>Дисциплина</th><th>Преподаватель</th><th>Оценка</th></tr></thead>
                        <tbody id="home-table"></tbody>
                    </table>
                </div>
            </div>

            <!-- СТУДЕНТЫ -->
            <div id="page-students" class="page">
                <div class="page-header">
                    <h1>Справочник студентов (ИСП-8-24)</h1>
                    <input type="text" id="student-search" class="search-box btn btn-outline" placeholder="Поиск по ФИО..." onkeyup="filterStudents(this.value)" style="width: 250px; cursor: text;">
                </div>
                <div class="table-box">
                    <table>
                        <thead><tr><th>ID</th><th>ФИО</th><th>Группа</th><th>Форма</th><th>Посещаемость</th></tr></thead>
                        <tbody id="students-table-body">
                            @foreach($students as $student)
                            <tr>
                                <td>{{ $student->id }}</td>
                                <td><strong>{{ $student->full_name }}</strong></td>
                                <td>ИСП-8-24</td>
                                <td>{{ $student->form }}</td>
                                <td>
                                    @php $todayStatus = $attendanceToday->get($student->id) ? $attendanceToday->get($student->id)->status : null; @endphp
                                    @if($todayStatus === 'Был') <span style="color:var(--success)"><i class="fa-solid fa-check"></i> Был</span>
                                    @elseif($todayStatus === 'Не был') <span style="color:var(--danger)"><i class="fa-solid fa-xmark"></i> Не был</span>
                                    @else <span style="color:var(--text-muted)">—</span> @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ГРУППЫ -->
            <div id="page-groups" class="page">
                <div class="page-header"><h1>Учебные группы</h1></div>
                <div class="table-box">
                    <table>
                        <thead><tr><th>Название</th><th>Курс</th><th>Специальность</th></tr></thead>
                        <tbody>
                            @foreach($groups as $group)
                            <tr><td><strong>{{ $group->name }}</strong></td><td>{{ $group->course }}</td><td>{{ $group->specialty }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ПРЕПОДАВАТЕЛИ -->
            <div id="page-teachers" class="page">
                <div class="page-header"><h1>Преподаватели</h1></div>
                <div class="table-box">
                    <table>
                        <thead><tr><th>ФИО</th><th>Кафедра</th><th>Должность</th></tr></thead>
                        <tbody>
                            @foreach($teachers as $teacher)
                            <tr><td><strong>{{ $teacher->full_name }}</strong></td><td>{{ $teacher->department }}</td><td>{{ $teacher->position }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ДИСЦИПЛИНЫ -->
            <div id="page-disciplines" class="page">
                <div class="page-header"><h1>Учебные дисциплины</h1></div>
                <div class="table-box">
                    <table>
                        <thead><tr><th>Название</th><th>Кафедра</th><th>Часы</th></tr></thead>
                        <tbody>
                            @foreach($disciplines as $discipline)
                            <tr><td><strong>{{ $discipline->name }}</strong></td><td>{{ $discipline->department }}</td><td>{{ $discipline->hours }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ЖУРНАЛ -->
            <div id="page-journal" class="page">
                <div class="page-header">
                    <h1>Журнал: <span id="journal-title">МДК.05.02</span></h1>
                    <select id="discipline-select" class="btn btn-outline" onchange="changeDiscipline(this.value)">
                        @foreach($disciplines as $discipline)
                            <option value="{{ $discipline->id }}">{{ $discipline->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="table-box">
                    <table>
                        <thead><tr><th>№</th><th>Студент</th><th>Оценка</th></tr></thead>
                        <tbody id="journal-body"></tbody>
                    </table>
                </div>
            </div>

            <!-- ВЕДОМОСТИ -->
            <div id="page-vedomost" class="page">
                <div class="page-header">
                    <h1>Формирование ведомости: <span id="vedomost-title">МДК.05.02</span></h1>
                    <div style="display:flex; gap:10px;">
                        <select id="vedomost-select" class="btn btn-outline" onchange="changeVedomost(this.value)">
                            @foreach($disciplines as $discipline)
                                <option value="{{ $discipline->id }}">{{ $discipline->name }}</option>
                            @endforeach
                        </select>
                        <button type="button" class="btn btn-outline" onclick="exportToExcel()"><i class="fa-solid fa-file-excel"></i> В Excel</button>
                        <button type="button" class="btn btn-primary" onclick="window.print()"><i class="fa-solid fa-print"></i> Распечатать</button>
                    </div>
                </div>
                <div class="table-box">
                    <table id="vedomost-table">
                        <thead><tr><th>№</th><th>ФИО студента</th><th>Дисциплина</th><th>Оценка</th></tr></thead>
                        <tbody id="vedomost-body"></tbody>
                    </table>
                </div>
            </div>

            <!-- ПОСЕЩАЕМОСТЬ (ПОЛНОСТЬЮ ДИНАМИЧЕСКАЯ) -->
            <div id="page-attendance" class="page">
                <div class="page-header">
                    <h1>Посещаемость</h1>
                    <input type="date" id="attendance-date" class="btn btn-outline" value="{{ date('Y-m-d') }}" onchange="changeAttendanceDate(this.value)">
                </div>
                <div class="table-box">
                    <table>
                        <thead><tr><th>Студент</th><th>Статус</th></tr></thead>
                        <tbody id="attendance-body">
                            <!-- Сюда ничего не пишем, всё через JS -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ОТЧЕТЫ -->
            <div id="page-reports" class="page">
                <div class="page-header"><h1>Аналитический отчет</h1></div>
                <div class="table-box">
                    <div class="chart-bar">
                        <div class="bar" id="bar5" style="height: 0%;"><span id="label5">Отлично (0)</span></div>
                        <div class="bar" id="bar4" style="height: 0%;"><span id="label4">Хорошо (0)</span></div>
                        <div class="bar" id="bar3" style="height: 0%;"><span id="label3">Удовл. (0)</span></div>
                        <div class="bar" id="bar2" style="height: 0%; background: var(--danger);"><span id="label2">Неуд. (0)</span></div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div class="toast-container" id="toast-container"></div>

    <script>
        let currentDisciplineId = 1;

        document.addEventListener('DOMContentLoaded', function() {
            if (localStorage.getItem('isLogged') === 'true') {
                document.getElementById('public-home').style.display = 'none';
                document.getElementById('app').style.display = 'flex';
                
                const role = localStorage.getItem('userRole');
                if (role === 'student') {
                    document.getElementById('app').classList.add('student-view');
                }
            }
            loadAll(currentDisciplineId);
            
            // Загружаем посещаемость сразу при старте
            const initialDate = document.getElementById('attendance-date').value;
            changeAttendanceDate(initialDate);
        });

        function openModal(id) { document.getElementById(id).classList.add('active'); }
        function closeModal(id) { document.getElementById(id).classList.remove('active'); }
        
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const existingToasts = Array.from(container.children);
            if (existingToasts.some(t => t.innerText.includes(message))) return; 

            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            const icon = type === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation';
            toast.innerHTML = `<i class="fa-solid ${icon}"></i> <span>${message}</span>`;
            
            if (container.children.length >= 3) container.removeChild(container.firstChild);

            container.appendChild(toast);
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.style.animation = 'fadeOut 0.3s ease-in forwards';
                    setTimeout(() => toast.remove(), 300);
                }
            }, 2000);
        }
        
        function login() {
            const l = document.getElementById('login-input').value.trim();
            const p = document.getElementById('password-input').value.trim();
            if ((l === 'teacher' || l === 'student') && p === '123') loginSuccess(l);
            else showToast('Неверный логин или пароль!', 'error');
        }
        
        function loginSuccess(role) {
            closeModal('login-modal');
            document.getElementById('public-home').style.display = 'none';
            document.getElementById('app').style.display = 'flex';
            
            localStorage.setItem('isLogged', 'true');
            localStorage.setItem('userRole', role);

            const app = document.getElementById('app');
            if (role === 'student') {
                app.classList.add('student-view');
                showToast('Вы вошли как Студент');
                showPage('page-home', document.querySelector('.menu a'));
            } else {
                app.classList.remove('student-view');
                showToast('Вы вошли как Преподаватель');
            }
            
            loadAll(currentDisciplineId);
            const initialDate = document.getElementById('attendance-date').value;
            changeAttendanceDate(initialDate);
        }

        function logout() {
            document.getElementById('app').style.display = 'none';
            document.getElementById('public-home').style.display = 'block';
            localStorage.removeItem('isLogged');
            localStorage.removeItem('userRole');
        }

        function showPage(id, el) {
            if (localStorage.getItem('userRole') === 'student' && id === 'page-vedomost') {
                showToast('Доступ запрещен', 'error');
                return;
            }
            document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
            document.getElementById(id).classList.add('active');
            document.querySelectorAll('.menu a').forEach(l => l.classList.remove('active'));
            el.classList.add('active');
        }

        function filterStudents(query) {
            const rows = document.querySelectorAll('#students-table-body tr');
            const lowerQuery = query.toLowerCase();
            rows.forEach(row => {
                const name = row.querySelector('td:nth-child(2)').innerText.toLowerCase();
                row.style.display = name.includes(lowerQuery) ? '' : 'none';
            });
        }

        function changeAttendanceDate(date) {
            fetch('/api/attendance/' + date)
                .then(res => res.json())
                .then(data => {
                    const tbody = document.getElementById('attendance-body');
                    tbody.innerHTML = ''; 

                    data.students.forEach(student => {
                        const isPresent = student.status === 'Был';
                        const isAbsent = student.status === 'Не был';
                        const checkStyle = isPresent ? 'opacity:1;' : 'opacity:0.3;';
                        const crossStyle = isAbsent ? 'opacity:1;' : 'opacity:0.3;';

                        tbody.innerHTML += `
                            <tr>
                                <td><strong>${student.full_name}</strong></td>
                                <td>
                                    <i class="fa-solid fa-check attendance-btn ${isPresent ? 'active-att' : ''}" 
                                       data-id="${student.id}" data-status="Был" 
                                       style="color:var(--success); cursor:pointer; font-size:18px; margin-right:10px; ${checkStyle}"></i>
                                    <i class="fa-solid fa-xmark attendance-btn ${isAbsent ? 'active-att' : ''}" 
                                       data-id="${student.id}" data-status="Не был" 
                                       style="color:var(--danger); cursor:pointer; font-size:18px; ${crossStyle}"></i>
                                </td>
                            </tr>
                        `;
                    });
                    attachAttendanceListeners(); 
                });
        }

        function exportToExcel() {
            const table = document.getElementById('vedomost-table');
            let csvContent = "";
            const headers = Array.from(table.querySelectorAll('thead th')).map(th => th.innerText);
            csvContent += headers.join(";") + "\r\n";
            const rows = table.querySelectorAll('tbody tr');
            rows.forEach(row => {
                const cells = Array.from(row.querySelectorAll('td')).map(td => td.innerText);
                csvContent += cells.join(";") + "\r\n";
            });
            const blob = new Blob(["\uFEFF" + csvContent], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement("a");
            link.href = URL.createObjectURL(blob);
            link.download = "vedomost.csv";
            link.click();
        }

        function loadAll(disciplineId) {
            fetch('/api/journal/' + disciplineId).then(res => res.json()).then(data => {
                const tbody = document.getElementById('journal-body');
                if(!tbody) return;
                tbody.innerHTML = '';
                data.students.forEach((s, i) => {
                    let btns = '';
                    [5, 4, 3, 2].forEach(g => {
                        let cls = (s.grade == g) ? ((g == 5 || g == 4) ? 'active good' : (g == 3 ? 'active neutral' : 'active bad')) : '';
                        btns += `<button type="button" class="grade-btn ${cls}" onclick="saveGrade(${s.id}, ${g}, this)">${g}</button>`;
                    });
                    tbody.innerHTML += `<tr><td>${i+1}</td><td>${s.full_name}</td><td><div class="grade-buttons">${btns}</div></td></tr>`;
                });
            });

            fetch('/api/journal/' + disciplineId).then(res => res.json()).then(data => {
                const tbody = document.getElementById('vedomost-body');
                if(!tbody) return;
                tbody.innerHTML = '';
                if(document.getElementById('vedomost-title')) {
                    document.getElementById('vedomost-title').innerText = data.discipline_name;
                }
                data.students.forEach((s, i) => {
                    let badge = s.grade ? `<span class="badge badge-${s.grade}">${s.grade}</span>` : 'Нет';
                    tbody.innerHTML += `<tr><td>${i+1}</td><td>${s.full_name}</td><td>${data.discipline_name}</td><td>${badge}</td></tr>`;
                });
            });

            fetch('/api/stats/' + disciplineId).then(res => res.json()).then(data => {
                document.getElementById('bar5').style.height = (data.c5 / data.max) * 100 + '%';
                document.getElementById('bar4').style.height = (data.c4 / data.max) * 100 + '%';
                document.getElementById('bar3').style.height = (data.c3 / data.max) * 100 + '%';
                document.getElementById('bar2').style.height = (data.c2 / data.max) * 100 + '%';
                document.getElementById('label5').innerText = `Отлично (${data.c5})`;
                document.getElementById('label4').innerText = `Хорошо (${data.c4})`;
                document.getElementById('label3').innerText = `Удовл. (${data.c3})`;
                document.getElementById('label2').innerText = `Неуд. (${data.c2})`;
                if(document.getElementById('countBad')) document.getElementById('countBad').innerText = data.c2;
            });

            fetch('/api/home-data').then(res => res.json()).then(data => {
                const tbody = document.getElementById('home-table');
                if(!tbody) return;
                tbody.innerHTML = '';
                data.forEach((s) => {
                    let badge = s.grade ? `<span class="badge badge-${s.grade}">${s.grade}</span>` : 'Нет';
                    tbody.innerHTML += `<tr><td><strong>${s.full_name}</strong></td><td>${s.group}</td><td>${s.discipline}</td><td>${s.teacher}</td><td>${badge}</td></tr>`;
                });
            });
        }

        function saveGrade(studentId, grade, btn) {
            if (localStorage.getItem('userRole') === 'student') {
                showToast('У вас нет прав на изменение оценок', 'error');
                return;
            }
            const parent = btn.parentElement;
            parent.querySelectorAll('.grade-btn').forEach(b => b.classList.remove('active', 'good', 'neutral', 'bad'));
            btn.classList.add('active');
            if(grade === 5 || grade === 4) btn.classList.add('good');
            else if(grade === 3) btn.classList.add('neutral');
            else if(grade === 2) btn.classList.add('bad');

            fetch('{{ route("save.grade") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ student_id: studentId, grade: grade, discipline_id: currentDisciplineId })
            }).then((res) => {
                if (res.ok) {
                    showToast('Оценка сохранена');
                    loadAll(currentDisciplineId);
                } else {
                    showToast('Ошибка сохранения', 'error');
                }
            });
        }

        function changeDiscipline(val) {
            currentDisciplineId = val;
            document.getElementById('journal-title').innerText = document.getElementById('discipline-select').options[document.getElementById('discipline-select').selectedIndex].text;
            loadAll(val);
        }

        function changeVedomost(val) {
            currentDisciplineId = val;
            loadAll(val); 
            document.getElementById('discipline-select').value = val; 
        }

        function attachAttendanceListeners() {
            document.querySelectorAll('.attendance-btn').forEach(btn => {
                const newBtn = btn.cloneNode(true);
                btn.replaceWith(newBtn);
            });
            
            document.querySelectorAll('.attendance-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    if (localStorage.getItem('userRole') === 'student') {
                        showToast('У вас нет прав на изменение посещаемости', 'error');
                        return;
                    }

                    const parent = this.parentElement;
                    parent.querySelectorAll('.attendance-btn').forEach(b => {
                        b.style.opacity = '0.3';
                        b.classList.remove('active-att');
                    });
                    this.style.opacity = '1';
                    this.classList.add('active-att');
                    
                    const selectedDate = document.getElementById('attendance-date').value;

                    fetch('{{ route("save.attendance") }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ 
                            student_id: this.getAttribute('data-id'), 
                            status: this.getAttribute('data-status'),
                            date: selectedDate 
                        })
                    }).then(res => {
                        if (res.ok) showToast('Посещаемость отмечена');
                        else showToast('Ошибка', 'error');
                    });
                });
            });
        }
    </script>
</body>
</html>