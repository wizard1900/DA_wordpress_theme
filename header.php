<!DOCTYPE html>
<html lang="ru" class="page">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="http://da-teacher.ru/favicon.ico" type="image/x-icon">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="theme-color" content="#111111">
  <meta name="Keywords"
    content="курсы школа английский немецкий французский испанский итальянский дети взрослые красногорск москва успенская трифонова изумрудные нахабино опалиха">
  <meta name="Description"
    content="Курсы (школа) иностранных языков для детей, школьников и взрослых, для начинающих и продолжающих в ДК «Подмосковье» и ндивидуально. Многолетний опыт">
  <title>Репетитор иностранных языков: английского, немецкого, французского, испанского, итальянского в Москве и
    Красногорске</title>

  <?php wp_head(); ?>
</head>

<body class="page__body">
  <div class="site-container">
    <div class="header__message">Для просмотра полной версии сайта используйте современные браузеры: Chrome, Opera
      и т. д.
      Связаться со мной можете по телефону или e-mail, которые находятся
      <a href="#bottom"> внизу </a>
      страницы
    </div>
    <header class="header">
      <div class="container header__container">
        <div class="header__person">Дмитрий Павловский</div>
        <div class="header__right">
          <div class="header__phone">
            <?php $phone_display = get_theme_mod('da_phone_display', '+7 905 777-61-43'); ?>
            <a class="header__phone" href="tel:<?php echo esc_attr(da_get_phone_tel()); ?>">
              т. <?php echo esc_html($phone_display); ?>
            </a>
          </div>

          <button class="header__button btn btn-reset" data-graph-path="callback">Записаться
            на консультацию</button>

        </div>

        <div class="graph-modal">
          <div class="graph-modal__container" role="dialog" aria-modal="true" data-graph-target="callback">
            <button class="btn-reset js-modal-close graph-modal__close" aria-label="Закрыть модальное окно"></button>
            <div class="graph-modal__content">
              <form action="#" class="graph-modal__form" method="POST" enctype="multipart/form-data">
                <h2 class="graph-modal__title">Оставьте Ваши контакты</h2>
                <span class="graph-modal__subtitle">и в ближайшее время я свяжусь с Вами</span>
                <div class="graph-modal__form-container">
                  <label class="graph-modal__form-label">
                    Ваше имя
                    <input type="text" name="name" class="input-reset graph-modal__form-input"
                      data-validate-field="name" placeholder="Введите Ваше имя">
                  </label>
                  <label class="graph-modal__form-label">
                    Ваш номер телефона
                    <input id="phone" type="tel" name="phone" class="input-reset graph-modal__form-input"
                      data-validate-field="phone">
                  </label>
                  <label class="graph-modal__form-label">
                    Ваш email
                    <input id="mail" type="email" name="email" class="input-reset graph-modal__form-input"
                      data-validate-field="email" class="graph-modal__form-label" placeholder="Введите Ваш e-mail">
                  </label>
                  <span class="graph-modal__error">укажите ваш телефон либо email</span>
                  <label class="graph-modal__form-label">
                    Текст сообщения
                    <textarea name="message" class="input-reset graph-modal__form-text"
                      placeholder="Не обязательно"></textarea>
                  </label>
                  <label class="custom-checkbox graph-modal__form-label">
                    <input type="checkbox" name="agree" class="custom-checkbox__input">
                    <span class="custom-checkbox__text"> Даю согласие на отправку персональных данных</span>
                  </label>
                  <button class="btn-reset btn graph-modal__form-btn" type="submit">Записаться</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </header>