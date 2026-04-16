<?php
session_start();
$loginErrors = $_SESSION['login_errors'] ?? [];
unset($_SESSION['login_errors']);
$registerErrors = $_SESSION['register_errors'] ?? [];
unset($_SESSION['register_errors']);

$isLoggedIn = isset($_SESSION['user_id']) ? 'true' : 'false';
$userName = $_SESSION['user_name'] ?? '';
$userPhone = $_SESSION['user_phone'] ?? '';

$bookingSuccess = $_SESSION['booking_success'] ?? false;
unset($_SESSION['booking_success']);
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>NEON | Киберклуб</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <header>
        <div class="container">
            <nav class="navbar">
                <a href="#" class="logo">NEON<span>ZONE</span></a>
                <ul class="nav-menu">
                    <li><a href="#home">Главная</a></li>
                    <li><a href="#computers">Компьютеры</a></li>
                    <li><a href="#pricing">Цены</a></li>
                    <li><a href="#booking">Бронь</a></li>
                    <li><a href="#contacts">Контакты</a></li>
                </ul>
                <div class="auth-buttons">
                    <?php if (isset($_SESSION['user_id'])): ?>
    <!-- Пользователь авторизован -->
    <a href="profile.php" class="btn-auth" style="text-decoration: none; margin-right: 10px;">
        <i class="fas fa-user"></i> <?= htmlspecialchars($_SESSION['user_name']) ?>
    </a>
    <a href="handlers/logout.php" class="btn-auth" style="text-decoration: none;">
        <i class="fas fa-sign-out-alt"></i> Выйти
    </a>
<?php else: ?>
    
                        <!-- Не авторизован -->
                        <button class="btn-auth" onclick="openModal('loginModal')">
                            <i class="fas fa-sign-in-alt"></i> Вход
                        </button>
                        <button class="btn-auth btn-auth-primary" onclick="openModal('registerModal')">
                            <i class="fas fa-user-plus"></i> Регистрация
                        </button>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>
    <section class="hero" id="home">
        <div class="hero-bg"></div>
        <div class="container">
            <div class="hero-content">
                <h1 class="neon-text float-animation">КИБЕРПРОСТРАНСТВО</h1>
                <span class="hero-subtitle">ИГРОВОЙ КОМПЬЮТЕРНЫЙ КЛУБ</span>
                <p>Погрузитесь в мир виртуальных реальностей на оборудовании нового поколения. Неоновая атмосфера, мощные ПК и бескомпромиссная скорость.</p>
                <a href="#booking" class="btn pulse-animation">ЗАБРОНИРОВАТЬ СЕАНС</a>
            </div>
        </div>
    </section>

    <section id="computers">
        <div class="container">
            <h2>НАШИ СИСТЕМЫ</h2>
            <div class="computers-grid">
                <div class="computer-card">
                    <h3 style="color: #00ffff; margin-bottom: 15px;">СТАНДАРТ</h3>
                    <ul class="specs-list">
                        <li>NVIDIA GeForce RTX 4060</li>
                        <li>Intel Core i5-13400F</li>
                        <li>32GB DDR5 RAM</li>
                        <li>Монитор 144Hz IPS</li>
                        <li>Механическая клавиатура</li>
                        <li>Игровая мышь 16000 DPI</li>
                    </ul>
                    <div style="text-align: center;">
                        <span style="color: #ff00ff; font-size: 1.5rem;">От 250₽/час</span>
                    </div>
                </div>

                <div class="computer-card">
                    <h3 style="color: #00ffff; margin-bottom: 15px;">ПРОФИ</h3>
                    <ul class="specs-list">
                        <li>NVIDIA GeForce RTX 4070 Ti</li>
                        <li>Intel Core i7-13700K</li>
                        <li>64GB DDR5 RAM</li>
                        <li>Монитор 240Hz IPS</li>
                        <li>Механическая клавиатура RGB</li>
                        <li>Игровая мышь 26000 DPI</li>
                    </ul>
                    <div style="text-align: center;">
                        <span style="color: #ff00ff; font-size: 1.5rem;">От 400₽/час</span>
                    </div>
                </div>

                <div class="computer-card">
                    <h3 style="color: #00ffff; margin-bottom: 15px;">ПРЕМИУМ</h3>
                    <ul class="specs-list">
                        <li>NVIDIA GeForce RTX 4090</li>
                        <li>Intel Core i9-13900K</li>
                        <li>64GB DDR5 RAM 6000MHz</li>
                        <li>Монитор 360Hz IPS</li>
                        <li>Механическая клавиатура кастом</li>
                        <li>Игровая мышь с керамическими ножками</li>
                    </ul>
                    <div style="text-align: center;">
                        <span style="color: #ff00ff; font-size: 1.5rem;">От 600₽/час</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="pricing">
        <div class="container">
            <h2>ТАРИФЫ</h2>
            <div class="pricing-grid">
                <div class="price-card">
                    <h3>БАЗОВЫЙ</h3>
                    <div class="price">250 <span>₽/час</span></div>
                    <ul class="price-features">
                        <li>Система СТАНДАРТ</li>
                        <li>Доступ ко всем играм</li>
                        <li>Базовая гарнитура</li>
                        <li>Стандартное кресло</li>
                    </ul>
                    <a href="#booking" class="btn" style="width: 100%;">ВЫБРАТЬ</a>
                </div>

                <div class="price-card featured">
                    <h3 style="color: #ff00ff;">ПРОФИ</h3>
                    <div class="price">400 <span>₽/час</span></div>
                    <ul class="price-features">
                        <li>Система ПРОФИ</li>
                        <li>Приоритетная поддержка</li>
                        <li>Профессиональная гарнитура</li>
                        <li>Игровое кресло премиум</li>
                    </ul>
                    <a href="#booking" class="btn" style="width: 100%; border-color: #ff00ff; color: #ff00ff;">ВЫБРАТЬ</a>
                </div>

                <div class="price-card">
                    <h3>НОЧНОЙ</h3>
                    <div class="price">1200 <span>₽/8 часов</span></div>
                    <ul class="price-features">
                        <li>Любая система на выбор</li>
                        <li>С 00:00 до 08:00</li>
                        <li>Бесплатные напитки</li>
                        <li>Буферная зона для сна</li>
                    </ul>
                    <a href="#booking" class="btn" style="width: 100%;">ВЫБРАТЬ</a>
                </div>
            </div>
        </div>
    </section>

    <section id="booking">
        <div class="container">
            <h2 class="glitch" data-text="ОНЛАЙН БРОНИРОВАНИЕ">ОНЛАЙН БРОНИРОВАНИЕ</h2>
            <div class="booking-form">
                <!-- Шаг 1: Выбор параметров -->
                <div id="step1">
                    <h3>Выберите параметры</h3>

                    <div class="form-group">
                        <label for="tariff"><i class="fas fa-desktop"></i> Тип системы</label>
                        <select id="tariff" class="form-control">
                            <option value="">Все системы</option>
                            <?php
                            // Получаем тарифы из БД
                            require 'handlers/DB-connect.php';

                            $pdo = getDbConnection();
                            $stmt = $pdo->query("SELECT * FROM tariffs WHERE is_active = 1");
                            while ($tariff = $stmt->fetch()) {
                                echo "<option value='{$tariff['id']}'>{$tariff['name']} ({$tariff['price_per_hour']}₽/час)</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="date"><i class="fas fa-calendar"></i> Дата</label>
                        <input type="date" id="date" class="form-control" required min="<?= date('Y-m-d') ?>">
                    </div>

                    <div class="form-group">
                        <label for="time"><i class="fas fa-clock"></i> Время начала</label>
                        <input type="time" id="time" class="form-control" required min="10:00" max="23:00">
                    </div>

                    <div class="form-group">
                        <label for="duration"><i class="fas fa-hourglass"></i> Длительность (часов)</label>
                        <select id="duration" class="form-control">
                            <option value="1">1 час</option>
                            <option value="2">2 часа</option>
                            <option value="3">3 часа</option>
                            <option value="4">4 часа</option>
                            <option value="5">5 часов</option>
                            <option value="6">6 часов</option>
                            <option value="8">8 часов</option>
                        </select>
                    </div>

                    <button type="button" id="checkAvailability" class="btn" style="width: 100%;">
                        <i class="fas fa-search"></i> Показать свободные компьютеры
                    </button>
                </div>

                <!-- Шаг 2: Выбор компьютера (появляется после проверки) -->
                <div id="step2" style="display: none; margin-top: 30px;">
                    <h3>Выберите компьютер</h3>

                    <div id="availabilityInfo" class="alert" style="margin-bottom: 20px; padding: 15px; border-radius: 5px;"></div>

                    <div id="computersList" class="computers-booking-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 15px; margin-bottom: 20px;">
                        <!-- Сюда будут подгружаться компьютеры -->
                    </div>

                    <form id="reservationForm" action="handlers/save_reservation.php" method="POST" style="display: none;">
                        <input type="hidden" name="computer_id" id="selectedComputer">
                        <input type="hidden" name="date" id="selectedDate">
                        <input type="hidden" name="time" id="selectedTime">
                        <input type="hidden" name="duration" id="selectedDuration">
                        <input type="hidden" name="tariff_id" id="selectedTariff">
                        <input type="hidden" name="total_price" id="selectedPrice">
                        <input type="hidden" name="used_bonus" id="usedBonus" value="0">
                        <input type="hidden" name="name" id="finalName">
                        <input type="hidden" name="phone" id="finalPhone">
                    </form>

                    <div id="bookingSummary" style="background: rgba(0, 255, 255, 0.1); padding: 20px; border-radius: 5px; margin-bottom: 20px; display: none;">
                        <h4 style="color: #00ffff; margin-bottom: 15px;">Ваш выбор:</h4>
                        <div id="bookingDetails"></div>

                        <div id="bonusSection" style="margin-top: 15px; display: none;">
    <div class="form-group">
        <label for="useBonus" style="color: #00ffff;">
            <i class="fas fa-coins"></i> Использовать бонусы (у вас <span id="userBonusBalance">0</span> баллов)
        </label>
        <input type="number" id="useBonus" class="form-control" min="0" max="0" value="0" step="1">
        <small style="color: #aaa;">1 бонус = 1 ₽ скидки</small>
    </div>
</div>

                        <div id="guestFields" style="margin-top: 15px; display: none;">
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label for="guestName" style="color: #00ffff;">Ваше имя</label>
                                <input type="text" id="guestName" class="form-control" placeholder="Введите имя" required>
                            </div>
                            <div class="form-group" style="margin-bottom: 15px;">
                                <label for="guestPhone" style="color: #00ffff;">Телефон</label>
                                <input type="tel" id="guestPhone" class="form-control" placeholder="+7 (___) ___-__-__" required>
                            </div>
                        </div>

                        <div id="authInfo" style="margin-top: 15px; display: none;">
                            <p><i class="fas fa-user"></i> Вы авторизованы как <strong id="authName"></strong></p>
                            <p><i class="fas fa-phone"></i> Телефон: <strong id="authPhone"></strong></p>
                        </div>
                    </div>

                    <button type="button" id="backToStep1" class="btn" style="margin-right: 10px;">
                        <i class="fas fa-arrow-left"></i> Назад
                    </button>
                    <button type="button" id="confirmBooking" class="btn btn-auth-primary" style="display: none;">
                        <i class="fas fa-check-circle"></i> Подтвердить бронирование
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section id="contacts">
        <div class="container">
            <h2>КОНТАКТЫ</h2>
            <div class="contacts-grid">
                <div class="contact-info">
                    <h3 style="color: #00ffff; margin-bottom: 30px;">КАК НАС НАЙТИ</h3>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h4 style="color: #fff; margin-bottom: 5px;">Адрес</h4>
                            <p style="color: #aaa;">г. Москва, ул. Кибернетическая, 88</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <h4 style="color: #fff; margin-bottom: 5px;">Телефон</h4>
                            <p style="color: #aaa;">+7 (999) 123-45-67</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <h4 style="color: #fff; margin-bottom: 5px;">Часы работы</h4>
                            <p style="color: #aaa;">Круглосуточно, без выходных</p>
                        </div>
                    </div>
                </div>

                <div class="contact-info">
                    <h3 style="color: #00ffff; margin-bottom: 30px;">О КЛУБЕ</h3>
                    <p style="color: #aaa; line-height: 1.8; margin-bottom: 30px;">
                        NEONZONE — это пространство где технологии встречаются с комфортом.
                        Мы создали место для настоящих геймеров, где каждый найдет идеальные
                        условия для игр, общения и развития.
                    </p>

                    <div style="margin-top: 40px;">
                        <h4 style="color: #fff; margin-bottom: 20px;">Мы в соцсетях</h4>
                        <div class="social-links" style="justify-content: flex-start;">
                            <a href="https://vk.com/kadze0408"><i class="fab fa-vk"></i></a>
                            <a href="#"><i class="fab fa-telegram"></i></a>
                            <a href="#"><i class="fab fa-discord"></i></a>
                            <a href="https://www.youtube.com/@kadze76"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="social-links">
                <a href="#"><i class="fab fa-vk"></i></a>
                <a href="#"><i class="fab fa-telegram"></i></a>
                <a href="#"><i class="fab fa-discord"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
                <a href="#"><i class="fab fa-twitch"></i></a>
            </div>

            <p style="margin: 20px 0; color: #888;">
                NEONZONE ©2026 | Киберпространство нового поколения
            </p>

            <p style="color: #666; font-size: 0.8rem;">
                Все компьютеры защищены от несанкционированного доступа. Курение запрещено.
            </p>
        </div>
    </footer>

    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;

                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
            });
        });

        const glitchElements = document.querySelectorAll('.glitch');
        let glitchActive = true;

        function toggleGlitchRandomly() {
            if (!glitchActive) return;

            glitchElements.forEach(el => {
                if (Math.random() > 0.3) {
                    el.style.opacity = '0.7';
                    el.style.animation = 'none';

                    setTimeout(() => {
                        el.style.opacity = '1';
                        el.style.animation = '';
                    }, Math.random() * 200 + 50);
                }
            });

            setTimeout(toggleGlitchRandomly, Math.random() * 3000 + 1000);
        }

        setTimeout(toggleGlitchRandomly, 2000);

        const cards = document.querySelectorAll('.computer-card, .price-card');
        cards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                if (glitchActive && Math.random() > 0.5) {
                    card.classList.add('glitch-effect');
                    setTimeout(() => {
                        card.classList.remove('glitch-effect');
                    }, 300);
                }
            });
        });

        const bookingResult = document.getElementById('bookingResult');
        const resultText = document.getElementById('resultText');

        function initPhoneMasks() {
            document.querySelectorAll('input[type="tel"]').forEach(field => {
                field.removeEventListener('input', phoneMaskHandler);
                field.removeEventListener('blur', phoneBlurHandler);

                field.addEventListener('input', phoneMaskHandler);
                field.addEventListener('blur', phoneBlurHandler);
            });
        }

        function phoneMaskHandler(e) {
            let value = this.value.replace(/\D/g, '');

            if (value.length > 0) {
                if (value[0] === '8') {
                    value = '7' + value.substring(1);
                } else if (value[0] !== '7') {
                    value = '7' + value;
                }

                let formatted = '+7';
                if (value.length > 1) {
                    formatted += ' (' + value.substring(1, Math.min(4, value.length));
                }
                if (value.length >= 4) {
                    formatted += ') ' + value.substring(4, Math.min(7, value.length));
                }
                if (value.length >= 7) {
                    formatted += '-' + value.substring(7, Math.min(9, value.length));
                }
                if (value.length >= 9) {
                    formatted += '-' + value.substring(9, 11);
                }
                this.value = formatted;
            } else {
                this.value = '';
            }
        }


        function phoneBlurHandler(e) {
            const phoneRegex = /^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/;
            if (this.value && !phoneRegex.test(this.value)) {
                this.style.borderColor = '#ff0000';
                this.style.boxShadow = '0 0 15px rgba(255, 0, 0, 0.3)';
            } else {
                this.style.borderColor = '#00ffff';
                this.style.boxShadow = '';
            }
        }

        const oldPhoneInput = document.getElementById('phone');
        if (oldPhoneInput) {
            oldPhoneInput.removeEventListener('input', oldPhoneInput._oldHandler);
            oldPhoneInput.removeEventListener('blur', oldPhoneInput._oldBlur);
        }

        document.addEventListener('DOMContentLoaded', initPhoneMasks);

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initPhoneMasks);
        } else {
            initPhoneMasks();
        }


        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }


        const registerForm = document.getElementById('registerForm');
        if (registerForm) {
            registerForm.addEventListener('submit', function(e) {
                const name = document.getElementById('regName').value.trim();
                const email = document.getElementById('regEmail').value.trim();
                const phone = document.getElementById('regPhone').value.trim();
                const pass = document.getElementById('regPassword').value;
                const confirm = document.getElementById('regConfirmPassword').value;

                document.querySelectorAll('#registerForm .form-control').forEach(field => {
                    field.style.borderColor = '#00ffff';
                    field.style.boxShadow = '';
                });

                let errorMessage = '';

                if (name === '') {
                    errorMessage = 'Введите имя';
                    document.getElementById('regName').style.borderColor = '#ff0000';
                } else if (name.length < 2) {
                    errorMessage = 'Имя должно содержать минимум 2 символа';
                    document.getElementById('regName').style.borderColor = '#ff0000';
                } else if (email === '') {
                    errorMessage = 'Введите email';
                    document.getElementById('regEmail').style.borderColor = '#ff0000';
                } else if (!email.includes('@') || !email.includes('.')) {
                    errorMessage = 'Введите корректный email';
                    document.getElementById('regEmail').style.borderColor = '#ff0000';
                } else if (phone === '') {
                    errorMessage = 'Введите телефон';
                    document.getElementById('regPhone').style.borderColor = '#ff0000';
                } else if (phone.replace(/\D/g, '').length !== 11) {
                    errorMessage = 'Телефон должен быть в формате +7 (999) 123-45-67';
                    document.getElementById('regPhone').style.borderColor = '#ff0000';
                } else if (pass === '') {
                    errorMessage = 'Введите пароль';
                    document.getElementById('regPassword').style.borderColor = '#ff0000';
                } else if (pass.length < 6) {
                    errorMessage = 'Пароль должен быть минимум 6 символов';
                    document.getElementById('regPassword').style.borderColor = '#ff0000';
                } else if (confirm === '') {
                    errorMessage = 'Подтвердите пароль';
                    document.getElementById('regConfirmPassword').style.borderColor = '#ff0000';
                } else if (pass !== confirm) {
                    errorMessage = 'Пароли не совпадают';
                    document.getElementById('regConfirmPassword').style.borderColor = '#ff0000';
                }

                if (errorMessage) {
                    e.preventDefault();
                    alert(errorMessage);
                    return false;
                }

                return true;
            });
        }

        // Проверка доступности компьютеров
        document.getElementById('checkAvailability').addEventListener('click', function() {
            const tariff = document.getElementById('tariff').value;
            const date = document.getElementById('date').value;
            const time = document.getElementById('time').value;
            const duration = document.getElementById('duration').value;

            if (!date || !time || !duration) {
                alert('Выберите дату, время и длительность');
                return;
            }

            // Показываем загрузку
            document.getElementById('computersList').innerHTML = '<div style="grid-column: 1/-1; text-align: center; padding: 30px;">Загрузка...</div>';
            document.getElementById('step2').style.display = 'block';

            // Запрос к серверу
            fetch(`handlers/check_availability.php?date=${date}&time=${time}&duration=${duration}&tariff_id=${tariff}`)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                        document.getElementById('step2').style.display = 'none';
                        return;
                    }

                    // Сохраняем параметры для формы
                    document.getElementById('selectedDate').value = date;
                    document.getElementById('selectedTime').value = time;
                    document.getElementById('selectedDuration').value = duration;
                    document.getElementById('selectedTariff').value = tariff;

                    // Показываем информацию о доступности
                    const infoDiv = document.getElementById('availabilityInfo');
                    if (data.available_count > 0) {
                        infoDiv.className = 'alert success';
                        infoDiv.style.background = 'rgba(0, 255, 0, 0.1)';
                        infoDiv.style.border = '1px solid #00ff00';
                        infoDiv.style.color = '#00ff00';
                        infoDiv.innerHTML = `<i class="fas fa-check-circle"></i> Доступно компьютеров: ${data.available_count} из ${data.total_count}`;
                    } else {
                        infoDiv.className = 'alert error';
                        infoDiv.style.background = 'rgba(255, 0, 0, 0.1)';
                        infoDiv.style.border = '1px solid #ff0000';
                        infoDiv.style.color = '#ff0000';
                        infoDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> Нет доступных компьютеров на выбранное время`;
                    }

                    // Отображаем компьютеры
                    let html = '';

                    // Доступные компьютеры (зелёные)
                    data.available.forEach(comp => {
                        html += `
        <div class="computer-booking-card" style="background: rgba(0, 255, 0, 0.1); border: 2px solid #00ff00; border-radius: 8px; padding: 15px; cursor: pointer;" onclick="selectComputer(this, ${comp.id}, ${comp.price}, '${comp.name}')">
            <h4 style="color: #00ff00; margin-bottom: 10px;">Компьютер #${comp.number}</h4>
            <p><strong>Тип:</strong> ${comp.tariff}</p>
            <p><strong>CPU:</strong> ${comp.cpu}</p>
            <p><strong>GPU:</strong> ${comp.gpu}</p>
            <p><strong>RAM:</strong> ${comp.ram} ГБ</p>
            <p><strong>Монитор:</strong> ${comp.monitor}</p>
            <p style="color: #00ff00; font-size: 1.2rem; margin-top: 10px;">${comp.price}₽/час</p>
            <p style="color: #00ff00; font-size: 1.2rem;">Итого: ${comp.price * duration}₽</p>
            <p style="color: #00ff00;"><i class="fas fa-check-circle"></i> Доступен</p>
        </div>
    `;
                    });

                    // Занятые компьютеры (красные, без возможности выбора)
                    data.booked.forEach(comp => {
                        html += `
        <div class="computer-booking-card" style="background: rgba(255, 0, 0, 0.1); border: 2px solid #ff0000; border-radius: 8px; padding: 15px; opacity: 0.7;">
            <h4 style="color: #ff0000; margin-bottom: 10px;">Компьютер #${comp.number}</h4>
            <p><strong>Тип:</strong> ${comp.tariff}</p>
            <p><strong>CPU:</strong> ${comp.cpu}</p>
            <p><strong>GPU:</strong> ${comp.gpu}</p>
            <p><strong>RAM:</strong> ${comp.ram} ГБ</p>
            <p><strong>Монитор:</strong> ${comp.monitor}</p>
            <p style="color: #ff0000; font-size: 1.2rem; margin-top: 10px;">${comp.price}₽/час</p>
            <p style="color: #ff0000;"><i class="fas fa-times-circle"></i> Занят</p>
        </div>
    `;
                    });

                    document.getElementById('computersList').innerHTML = html;

                    // Показываем кнопку подтверждения
                    document.getElementById('confirmBooking').style.display = 'none';
                    document.getElementById('bookingSummary').style.display = 'none';
                })
                .catch(error => {
                    console.error('Ошибка:', error);
                    alert('Произошла ошибка при проверке доступности');
                });
        });

        // Выбор компьютера
        function selectComputer(element, computerId, pricePerHour, computerName) {
            // Сбрасываем выделение
            document.getElementById('selectedPrice').dataset.pricePerHour = pricePerHour;
            document.querySelectorAll('.computer-booking-card').forEach(card => {
                card.style.border = '2px solid #00ff00';
            });
            element.style.border = '4px solid #ff00ff';

            // Сохраняем данные
            document.getElementById('selectedComputer').value = computerId;
            const duration = document.getElementById('duration').value;
            const totalPrice = pricePerHour * duration;
            document.getElementById('selectedPrice').value = totalPrice;

            const date = document.getElementById('date').value;
            const time = document.getElementById('time').value;

            // Показываем блок сводки
            document.getElementById('bookingSummary').style.display = 'block';
            document.getElementById('bookingDetails').innerHTML = `
        <p><strong>Компьютер:</strong> ${computerName}</p>
        <p><strong>Дата:</strong> ${date}</p>
        <p><strong>Время:</strong> ${time}</p>
        <p><strong>Длительность:</strong> ${duration} ч</p>
        <p><strong>Итого:</strong> <span style="color: #00ffff; font-size: 1.3rem;">${totalPrice} ₽</span></p>
    `;

            // В зависимости от авторизации показываем нужные поля
            if (window.isLoggedIn) {
                document.getElementById('guestFields').style.display = 'none';
                document.getElementById('authInfo').style.display = 'block';
                document.getElementById('authName').innerText = window.userName;
                document.getElementById('authPhone').innerText = window.userPhone || 'не указан';
                // Заполняем скрытые поля данными из сессии
                document.getElementById('finalName').value = window.userName;
                document.getElementById('finalPhone').value = window.userPhone;
            } else {
                document.getElementById('guestFields').style.display = 'block';
                document.getElementById('authInfo').style.display = 'none';
                // Очищаем скрытые поля (заполнятся при подтверждении)
                document.getElementById('finalName').value = '';
                document.getElementById('finalPhone').value = '';
            }

            // Показываем кнопку подтверждения
            document.getElementById('confirmBooking').style.display = 'inline-block';

            // Внутри selectComputer, после установки видимости guestFields/authInfo
if (window.isLoggedIn) {
    document.getElementById('bonusSection').style.display = 'block';
    // Загружаем актуальный баланс бонусов с сервера
    fetch('handlers/get_bonus_balance.php')
        .then(r => r.json())
        .then(data => {
            const balance = data.balance || 0;
            document.getElementById('userBonusBalance').textContent = balance;
            const input = document.getElementById('useBonus');
            input.max = balance;
            input.value = 0;
        });
} else {
    document.getElementById('bonusSection').style.display = 'none';
}
        }

        document.getElementById('confirmBooking').addEventListener('click', function() {
            if (window.isLoggedIn) {
                // Для авторизованных данные уже есть в скрытых полях
                document.getElementById('reservationForm').submit();
            } else {
                // Для гостей берём из полей ввода
                const name = document.getElementById('guestName').value.trim();
                const phone = document.getElementById('guestPhone').value.trim();

                if (!name) {
                    alert('Введите имя');
                    return;
                }
                if (!phone || phone.replace(/\D/g, '').length !== 11) {
                    alert('Введите корректный телефон в формате +7 (999) 123-45-67');
                    return;
                }

                document.getElementById('finalName').value = name;
                document.getElementById('finalPhone').value = phone;
                document.getElementById('reservationForm').submit();
            }
        });


        // Кнопка "Назад"
        document.getElementById('backToStep1').addEventListener('click', function() {
            document.getElementById('step2').style.display = 'none';
        });

        // Устанавливаем минимальную дату и время
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('date').setAttribute('min', today);

            // Устанавливаем текущее время + 1 час как минимальное
            const now = new Date();
            now.setHours(now.getHours() + 1);
            const minTime = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');
            document.getElementById('time').setAttribute('min', minTime);
        });
        window.isLoggedIn = <?= json_encode(isset($_SESSION['user_id'])) ?>;
        window.userName = <?= json_encode($userName) ?>;
        window.userPhone = <?= json_encode($userPhone) ?>;

        // В конце скрипта добавьте
document.addEventListener('input', function(e) {
    if (e.target.id === 'useBonus') {
        let bonusUsed = parseInt(e.target.value) || 0;
        const maxBonus = parseInt(e.target.max) || 0;
        if (bonusUsed > maxBonus) {
            bonusUsed = maxBonus;
            e.target.value = maxBonus;
        }
        if (bonusUsed < 0) {
            bonusUsed = 0;
            e.target.value = 0;
        }

        const duration = parseInt(document.getElementById('selectedDuration').value);
        const pricePerHour = parseFloat(document.getElementById('selectedPrice').dataset?.pricePerHour || '0');
        const totalPrice = pricePerHour * duration;
        const finalPrice = Math.max(0, totalPrice - bonusUsed);

        // Обновляем отображение итоговой цены
        const detailsDiv = document.getElementById('bookingDetails');
        let html = detailsDiv.innerHTML;
        html = html.replace(/Итого:.*?₽<\/span>/, `Итого: <span style="color: #00ffff; font-size: 1.3rem;">${finalPrice} ₽</span>`);
        detailsDiv.innerHTML = html;

        // Сохраняем итоговую цену в скрытое поле
        document.getElementById('selectedPrice').value = finalPrice;
        // Также сохраняем количество использованных бонусов в скрытое поле (добавим его)
        document.getElementById('usedBonus').value = bonusUsed;
    }
});
    </script>

    <?php require $_SERVER['DOCUMENT_ROOT'] . '/src/pages/blocks/auth-form.php'; ?>
    <?php require $_SERVER['DOCUMENT_ROOT'] . '/src/pages/blocks/register-form.php'; ?>

    <?php if ($bookingSuccess): ?>
        <div id="success-message" style="background: rgba(0,255,0,0.2); border: 2px solid #00ff00; color: #00ff00; padding: 15px; margin: 20px auto; max-width: 600px; text-align: center; border-radius: 5px; position: relative;">
            <i class="fas fa-check-circle" style="margin-right: 10px;"></i> Бронирование успешно создано!
            <span style="position: absolute; right: 15px; cursor: pointer;" onclick="this.parentElement.style.display='none'">✖</span>
        </div>
        <script>
            setTimeout(function() {
                var msg = document.getElementById('success-message');
                if (msg) msg.style.display = 'none';
            }, 5000);
        </script>
    <?php endif; ?>
</body>

</html>