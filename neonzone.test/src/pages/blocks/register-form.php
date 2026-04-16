<div id="registerModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeModal('registerModal')">&times;</span>
        <h2>Регистрация</h2>
        <?php if (!empty($registerErrors)): ?>
    <div style="background: rgba(255,0,0,0.2); border:1px solid #ff0000; padding:10px; margin-bottom:15px; color:#ff0000;">
        <?= implode('<br>', $registerErrors) ?>
    </div>
<?php endif; ?>
        <form action="/handlers/save_user.php" method="POST">
            <div class="form-group">
                <label for="regName"><i class="fas fa-user"></i> Имя</label>
                <input type="text" id="regName" name="name" class="form-control" required placeholder="Ваше имя">
            </div>
            <div class="form-group">
                <label for="regEmail"><i class="fas fa-envelope"></i> Email</label>
                <input type="email" id="regEmail" name="email" class="form-control" required placeholder="example@email.com">
            </div>
            <div class="form-group">
                <label for="regPhone"><i class="fas fa-phone"></i> Телефон</label>
                <input type="tel" id="regPhone" name="phone" class="form-control" required placeholder="+7 (___) ___-__-__">
            </div>
            <div class="form-group">
                <label for="regPassword"><i class="fas fa-lock"></i> Пароль</label>
                <input type="password" id="regPassword" name="password" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="regConfirmPassword"><i class="fas fa-lock"></i> Подтвердите пароль</label>
                <input type="password" id="regConfirmPassword" class="form-control" required>
            </div>

             <div class="form-group checkbox-group">
                <label class="checkbox-label" style="font-size: 11px; display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" name="personal_data_consent" value="1" required style="width: 16px; height: 16px;">
                    Я даю согласие на обработку моих персональных данных
                </label>
                <small class="consent-hint" style="font-size: 10px; display: block; margin-top: 5px; margin-left: 24px;">
                    С условиями <a href="/privacy-policy" target="_blank">политики конфиденциальности</a> ознакомлен(а)
                </small>
            </div>

            <button type="submit" class="btn-auth" style="width: 100%; justify-content: center;">
                <i class="fas fa-user-plus"></i> Зарегистрироваться
            </button>
            <div class="switch-auth">
                Уже есть аккаунт? <a onclick="openModal('loginModal'); closeModal('registerModal')">Войти</a>
            </div>
        </form>
    </div>
</div>