<?php get_header(); ?>

<main>
  <?php
  $hero_text = get_theme_mod(
    'hero_text',
    'Научу общаться на английском, французском, испанском, немецком, итальянском языках'
  );
  $hero_photo = get_theme_mod('hero_photo');
  ?>

  <section class="hero">

    <!-- DESKTOP -->
    <div class="container hero__container hero__container--desktop">
      <div class="hero__info">
        <h1 class="hero__title">
          <span>Преподаватель иностранных языков</span>
          Дмитрий Антонович Павловский
        </h1>

        <p class="hero__text">
          <?php echo esc_html($hero_text); ?>
        </p>

        <button class="hero__button btn btn-reset" data-graph-path="callback">
          Записаться
        </button>
      </div>

      <div class="hero__photo">
        <?php if ($hero_photo): ?>
          <img src="<?php echo esc_url($hero_photo); ?>" class="image" loading="lazy" alt="Фото преподавателя">
        <?php else: ?>
          <picture>
            <source srcset="<?php echo get_template_directory_uri(); ?>/assets/img/da.webp" type="image/webp">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/da.jpg" class="image" loading="lazy"
              alt="Фото преподавателя">
          </picture>
        <?php endif; ?>
      </div>
    </div>

    <!-- MOBILE -->
    <div class="container hero__container hero__container--mobile">
      <h1 class="hero__title">
        <span>Преподаватель иностранных языков</span>
        Дмитрий Антонович Павловский
      </h1>

      <div class="hero__photo">
        <?php if ($hero_photo): ?>
          <img src="<?php echo esc_url($hero_photo); ?>" class="image" loading="lazy" alt="Фото преподавателя">
        <?php else: ?>
          <picture>
            <source srcset="<?php echo get_template_directory_uri(); ?>/assets/img/da.webp" type="image/webp">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/da.jpg" class="image" loading="lazy"
              alt="Фото преподавателя">
          </picture>
        <?php endif; ?>
      </div>

      <p class="hero__text">
        <?php echo esc_html($hero_text); ?>
      </p>

      <button class="hero__button btn btn-reset" data-graph-path="callback">
        Записаться
      </button>
    </div>
  </section>

  <?php
  $about_text = get_theme_mod('about_text');
  $about_photo = get_theme_mod('about_photo');
  ?>

  <section class="about-me">
    <div class="container about-me__container">

      <div class="about-me__photo">
        <?php if ($about_photo): ?>
          <img src="<?php echo esc_url($about_photo); ?>" class="image" loading="lazy" alt="Фото секции «Обо мне»">
        <?php else: ?>
          <picture>
            <source srcset="<?php echo get_template_directory_uri(); ?>/assets/img/gruppa2.webp" type="image/webp">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/gruppa2.jpg" class="image" loading="lazy"
              alt="Фото секции «Обо мне»">
          </picture>
        <?php endif; ?>
      </div>

      <div class="about-me__info">
        <div class="about-me__header">
          <a href="https://dkpodmoskovie.ru/groups/5" class="about-me__logo" target="_blank" rel="noopener">
            <img class="header__img" src="<?php echo get_template_directory_uri(); ?>/assets/img/dk-new.jpg"
              alt="Дворец культуры Подмосковье">
          </a>

          <h2 class="about-me__title">Обо мне</h2>
        </div>

        <?php if ($about_text): ?>
          <div class="about-me__text">
            <?php echo wpautop(wp_kses_post($about_text)); ?>
          </div>
        <?php endif; ?>

        <a href="https://super-teacher.narod.ru/pavlovskiy.html" class="about-me__detail" target="_blank"
          rel="noopener">
          Подробнее
        </a>

        <a href="https://super-teacher.narod.ru/myfile.html" class="about-me__detail" target="_blank" rel="noopener">
          Дипломы и сертификаты
        </a>
      </div>

    </div>
  </section>


  <section class="doing">
    <div class="container doing__container">
      <h2 class="doing__title">Что вы <strong class="strong">получаете</strong> от занятий</h2>
      <ul class="doing__list list-reset accordion-container">
        <li class="doing__level ac js-enabled is-active">
          <button class="doing__level-title ac-header ac-trigger btn-reset">На начальном этапе
            <svg class="doing__level-icon" width="47" height="47" viewBox="0 0 50 50" fill="none"
              xmlns="http://www.w3.org/2000/svg">
              <ellipse cx="25" cy="25" rx="25" ry="25" fill="#CACACA" />
              <path fill-rule="evenodd" clip-rule="evenodd"
                d="M25.0571 24.0571L25.0571 9L25.9429 9L25.9429 24.0571L33.8835 24.0571L41 24.0571L41 24.9429L25.9429 24.9429L25.9429 40L25.0571 40L25.0571 24.9429L10 24.9429L10 24.0571L25.0571 24.0571Z"
                fill="none" />
            </svg>
          </button>
          <ul class="doing__sublist list-reset ac-panel">
            <li class="doing__item">знакомство с буквами и звуками иностранного языка,
              отработка правильного произношения;</li>
            <li class="doing__item">
              обучение пользованию транскрипцией (особенно английский и французский
              языки);
            </li>
            <li class="doing__item">
              обучение чтению на иностранном языке и пониманию прочитанного,
              формирование первоначального запаса слов;
            </li>
            <li class="doing__item">
              получение первоначальных сведений о грамматике;
            </li>
            <li class="doing__item">
              отработка правильного написания букв и изученных слов;
            </li>
            <li class="doing__item">
              формирование навыка воспринимать речь на иностранном языке на слух;
            </li>
            <li class="doing__item">
              формирование базовых навыков устной речи.
            </li>
          </ul>
        </li>

        <li class="doing__level ac">

          <button class="doing__level-title ac-header ac-trigger btn-reset">На среднем этапе
            <svg class="doing__level-icon" width="47" height="47" viewBox="0 0 50 50" fill="none"
              xmlns="http://www.w3.org/2000/svg">
              <ellipse cx="25" cy="25" rx="25" ry="25" fill="#CACACA" />
              <path fill-rule="evenodd" clip-rule="evenodd"
                d="M25.0571 24.0571L25.0571 9L25.9429 9L25.9429 24.0571L33.8835 24.0571L41 24.0571L41 24.9429L25.9429 24.9429L25.9429 40L25.0571 40L25.0571 24.9429L10 24.9429L10 24.0571L25.0571 24.0571Z"
                fill="none" />
            </svg>
          </button>
          <ul class="doing__sublist list-reset ac-panel">
            <li class="doing__item">
              систематическое освоение лексики и грамматики иностранного языка;
            </li>
            <li class="doing__item">
              совершенствование навыков чтения и
              восприятия иностранной речи на слух;
            </li>
            <li class="doing__item">
              продолжение работы по развитию устной речи;
            </li>
            <li class="doing__item">
              целенаправленная подготовка к сдаче <strong>ОГЭ</strong>
              (письменная часть, устная часть).
            </li>
          </ul>
        </li>

        <li class="doing__level ac">
          <button class="doing__level-title ac-header ac-trigger btn-reset">На продвинутом этапе
            <svg class="doing__level-icon" width="47" height="47" viewBox="0 0 50 50" fill="none"
              xmlns="http://www.w3.org/2000/svg">
              <ellipse cx="25" cy="25" rx="25" ry="25" fill="#CACACA" />
              <path fill-rule="evenodd" clip-rule="evenodd"
                d="M25.0571 24.0571L25.0571 9L25.9429 9L25.9429 24.0571L33.8835 24.0571L41 24.0571L41 24.9429L25.9429 24.9429L25.9429 40L25.0571 40L25.0571 24.9429L10 24.9429L10 24.0571L25.0571 24.0571Z"
                fill="none" />
            </svg>
          </button>
          <ul class="doing__sublist  list-reset ac-panel">
            <li class="doing__item">
              дальнейшее систематическое освоение лексики и грамматики иностранного
              языка;
            </li>
            <li class="doing__item">
              дальнейшее совершенствование навыков чтения и восприятия иностранной
              речи на слух;
            </li>
            <li class="doing__item">
              продолжение работы по развитию устной речи;
            </li>
            <li class="doing__item">
              целенаправленная подготовка к сдаче <strong>ЕГЭ</strong> (письменная часть, устная часть).
            </li>
          </ul>
        </li>

        <li class="doing__level ac">

          <button class="doing__level-title ac-header ac-trigger btn-reset">На каждом этапе
            <svg class="doing__level-icon" width="47" height="47" viewBox="0 0 50 50" fill="none"
              xmlns="http://www.w3.org/2000/svg">
              <ellipse cx="25" cy="25" rx="25" ry="25" fill="#CACACA" />
              <path fill-rule="evenodd" clip-rule="evenodd"
                d="M25.0571 24.0571L25.0571 9L25.9429 9L25.9429 24.0571L33.8835 24.0571L41 24.0571L41 24.9429L25.9429 24.9429L25.9429 40L25.0571 40L25.0571 24.9429L10 24.9429L10 24.0571L25.0571 24.0571Z"
                fill="none" />
            </svg>

          </button>
          <ul class="doing__sublist  list-reset ac-panel">
            <li class="doing__item">традиционная (классическая) методика
              с учётом современных требований;</li>
            <li class="doing__item">программа на уровне спецшколы;</li>
            <li class="doing__item">
              оптимальное сочетание занятий с преподавателем и самостоятельной работы;
            </li>
            <li class="doing__item">
              обязательные домашние задания;
            </li>
            <li class="doing__item">
              развитие интеллекта учащихся, навыков и умений самостоятельной работы;
            </li>
            <li class="doing__item">
              помощь в освоении школьной программы;
            </li>
            <li class="doing__item">
              работа над произношением на протяжении всего курса обучения;
            </li>
            <li class="doing__item">
              систематическая отработка грамматики и лексики до свободного владения;
            </li>
            <li class="doing__item">
              тренировка восприятия иностранной речи на слух на каждом занятии;
            </li>
            <li class="doing__item">
              использование видео на иностранном языке;
            </li>
            <li class="doing__item">
              индивидуальный учёт текущих промежуточных результатов обучения;
            </li>
            <li class="doing__item">
              регулярное выполнение заданий в формате ОГЭ / ЕГЭ;
            </li>
            <li class="doing__item">
              в конце каждого учебного года достигнутый уровень владения языком
              подтверждается независимым тестированием.
            </li>
          </ul>
        </li>
      </ul>
      <div class="doing__decor"></div>
    </div>
  </section>

  <section class="price">
    <div class="container price__container">
      <h2 class="price__title"><strong class="strong">Стоимость</strong> занятий</h2>
      <div class="price__content">
        <h3 class="price__type">В группах</h3>
        <div class="price__description">
          <h4 class="price__students">Школьники</h4>
          <ul class="price__list list-reset">
            <li class="price__list-element">2 занятия в неделю по 45 минут —
              <?php echo esc_html(get_theme_mod('price_school_2x45', 3300)); ?> рублей в месяц
              (8 занятий)
            </li>
            <li class="price__list-element">1 занятие в неделю по 45 минут —
              <?php echo esc_html(get_theme_mod('price_school_1x45', 1650)); ?> рублей в месяц
              (4 занятия)
            </li>
          </ul>
          <h4 class="price__students">Взрослые (18+)</h4>
          <ul class="price__list list-reset">
            <li class="price__list-element">2 занятия в неделю по 45 минут —
              <?php echo esc_html(get_theme_mod('price_adult_2x45', 1650)); ?> рублей в месяц
              (8 занятий)
            </li>
            <li class="price__list-element">1 занятие в неделю по 90 минут —
              <?php echo esc_html(get_theme_mod('price_adult_1x90', 1650)); ?> рублей в месяц
              (4 занятия)
            </li>
            <li class="price__list-element">1 занятие в неделю по 45 минут —
              <?php echo esc_html(get_theme_mod('price_adult_1x45', 1650)); ?> рублей в месяц
              (4 занятия)
            </li>
          </ul>
        </div>

      </div>
      <div class="price__content">
        <h3 class="price__type">Индивидуально</h3>
        <div class="price__description">
          <h4 class="price__students">Школьники / Взрослые (18+)</h4>
          <ul class="price__list list-reset">
            <li class="price__list-element">1 занятие по 45 минут —
              <?php echo esc_html(get_theme_mod('price_ind_45', 1000)); ?> рублей (оффлайн)
            </li>
            <li class="price__list-element">1 занятие по 60 минут —
              <?php echo esc_html(get_theme_mod('price_ind_60', 1000)); ?> рублей (онлайн)
            </li>
          </ul>
        </div>
      </div>
    </div>
  </section>
  <section class="consultation">
    <div class="container consultation__container">
      <h2 class="consultation__title">Запишитесь на бесплатную консультацию</h2>
      <span class="consultation__subtitle">
        Помогу подобрать оптимальный формат занятий
      </span>
      <button class="btn-reset btn consultation__btn" data-graph-path="callback">Записаться</button>
    </div>
  </section>
  <section class="comments">
    <div class="container comments__container">
      <h2 class="comments__title">Отзывы моих учеников</h2>

      <div class="swiper comments__swiper">
        <div class="swiper-wrapper">

          <div class="swiper-slide comments__swiper-slide">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/screen/1.jpg" class="comments__screen"
              alt="Скрин отзыва">
          </div>

          <div class="swiper-slide comments__swiper-slide">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/screen/2.jpg" class="comments__screen"
              alt="Скрин отзыва">
          </div>

          <div class="swiper-slide comments__swiper-slide">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/screen/3.jpg" class="comments__screen"
              alt="Скрин отзыва">
          </div>

          <div class="swiper-slide comments__swiper-slide">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/screen/4.jpg" class="comments__screen"
              alt="Скрин отзыва">
          </div>

          <div class="swiper-slide comments__swiper-slide">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/screen/5.jpg" class="comments__screen"
              alt="Скрин отзыва">
          </div>

        </div>

        <div class="swiper-pagination"></div>
      </div>

      <button class="btn-reset comments__btn-prev">
        <svg>
          <use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/img/sprite.svg#left-arrow"></use>
        </svg>
      </button>

      <button class="btn-reset comments__btn-next">
        <svg>
          <use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/img/sprite.svg#right-arrow"></use>
        </svg>
      </button>

      <div class="comments__more">
        <a href="https://yandex.ru/maps/org/studiya_inostrannykh_yazykov_dvortsa_kultury_podmoskovye/1069470575/reviews/?ll=37.319980%2C55.823779&z=13"
          class="comments__more-link" target="_blank">
          Показать больше отзывов
        </a>
      </div>

    </div>
  </section>

  <section id="contacts" class="contacts">
    <div class="container contacts__container">
      <span class="contacts__question">Готовы учиться вместе?</span>
      <h2 id="bottom" class="contacts__title">Свяжитесь со мной удобным вам способом:</h2>

      <?php
      $phone_display = get_theme_mod('da_phone_display', '+7 905 777-61-00');
      $phone_tel = get_theme_mod('da_phone_tel', '+79057776100');
      $email = get_theme_mod('da_email', 'dmtr@yandex.ru');
      ?>

      <div class="contacts__phone">
        Телефон / WhatsApp:
        <a href="tel:<?php echo esc_attr(da_get_phone_tel()); ?>">
          <?php echo esc_html(get_theme_mod('da_phone_display', '+7 905 777-61-43')); ?>
        </a>
      </div>

      <div class="contacts__mail">
        E-mail:
        <a href="mailto:<?php echo esc_attr($email); ?>">
          <?php echo esc_html($email); ?>
        </a>
      </div>

      <div class="contacts__social">
        <?php
        $wa = da_get_whatsapp_url();                 // генерируем из телефона
        $tg = da_get_telegram_url();                 // генерируем из username
        $vk = get_theme_mod('da_social_vk', '');
        $ok = get_theme_mod('da_social_ok', '');
        ?>

        <?php if (!empty($wa)): ?>
          <a class="contacts__social-item" href="<?php echo esc_url($wa); ?>" target="_blank" rel="noopener">
            <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path
                d="M24 48C37.2548 48 48 37.2548 48 24C48 10.7452 37.2548 0 24 0C10.7452 0 0 10.7452 0 24C0 37.2548 10.7452 48 24 48Z"
                fill="" />
              <path fill-rule="evenodd" clip-rule="evenodd"
                d="M24.7911 37.3525H24.7852C22.3967 37.3517 20.0498 36.7524 17.9653 35.6154L10.4 37.6L12.4246 30.2048C11.1757 28.0405 10.5186 25.5855 10.5196 23.0702C10.5228 15.2017 16.9248 8.79999 24.7909 8.79999C28.6086 8.80164 32.1918 10.2879 34.8862 12.9854C37.5806 15.6828 39.0636 19.2683 39.0621 23.0815C39.059 30.9483 32.6595 37.3493 24.7911 37.3525ZM18.3159 33.0319L18.749 33.2889C20.5702 34.3697 22.6578 34.9415 24.7863 34.9423H24.7911C31.3288 34.9423 36.6499 29.6211 36.6525 23.0807C36.6538 19.9112 35.4212 16.9311 33.1817 14.689C30.9422 12.4469 27.964 11.2115 24.7957 11.2104C18.2529 11.2104 12.9318 16.5311 12.9292 23.0711C12.9283 25.3124 13.5554 27.4951 14.7427 29.3836L15.0248 29.8324L13.8265 34.2095L18.3159 33.0319ZM31.4924 26.154C31.7411 26.2742 31.9091 26.3554 31.9808 26.4751C32.0699 26.6238 32.0699 27.3378 31.7729 28.1708C31.4756 29.0038 30.051 29.764 29.3659 29.8663C28.7516 29.9582 27.9741 29.9965 27.1199 29.725C26.602 29.5607 25.9379 29.3413 25.0871 28.9739C21.7442 27.5304 19.485 24.2904 19.058 23.678C19.0281 23.6351 19.0072 23.6051 18.9955 23.5895L18.9927 23.5857C18.804 23.3339 17.5395 21.6468 17.5395 19.9008C17.5395 18.2582 18.3463 17.3973 18.7177 17.001C18.7432 16.9739 18.7666 16.9489 18.7875 16.926C19.1144 16.569 19.5007 16.4797 19.7384 16.4797C19.9761 16.4797 20.2141 16.4819 20.4219 16.4924C20.4475 16.4937 20.4742 16.4935 20.5017 16.4933C20.7095 16.4921 20.9686 16.4906 21.2242 17.1045C21.3225 17.3407 21.4664 17.691 21.6181 18.0604C21.9249 18.8074 22.264 19.6328 22.3236 19.7522C22.4128 19.9307 22.4722 20.1389 22.3533 20.3769C22.3355 20.4126 22.319 20.4463 22.3032 20.4785C22.2139 20.6608 22.1483 20.7948 21.9967 20.9718C21.9372 21.0413 21.8756 21.1163 21.814 21.1913C21.6913 21.3407 21.5687 21.4901 21.4619 21.5965C21.2833 21.7743 21.0975 21.9672 21.3055 22.3242C21.5135 22.6812 22.2292 23.8489 23.2892 24.7945C24.4288 25.8109 25.4192 26.2405 25.9212 26.4582C26.0192 26.5008 26.0986 26.5352 26.1569 26.5644C26.5133 26.7429 26.7213 26.713 26.9294 26.4751C27.1374 26.2371 27.8208 25.4338 28.0584 25.0769C28.2961 24.7201 28.5339 24.7795 28.8607 24.8984C29.1877 25.0176 30.9408 25.8801 31.2974 26.0586C31.367 26.0934 31.4321 26.1249 31.4924 26.154Z"
                fill="#FDFDFD" />
            </svg>
          </a>
        <?php endif; ?>

        <?php if (!empty($tg)): ?>
          <a class="contacts__social-item" href="<?php echo esc_url($tg); ?>" target="_blank" rel="noopener">
            <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path
                d="M24 48C37.2548 48 48 37.2548 48 24C48 10.7452 37.2548 0 24 0C10.7452 0 0 10.7452 0 24C0 37.2548 10.7452 48 24 48Z"
                fill="" />
              <path
                d="M8.93822 25.174C11.7438 23.6286 14.8756 22.3388 17.8018 21.0424C22.836 18.919 27.8902 16.8324 32.9954 14.8898C33.9887 14.5588 35.7734 14.2351 35.9484 15.7071C35.8526 17.7907 35.4584 19.8621 35.188 21.9335C34.5017 26.4887 33.7085 31.0283 32.935 35.5685C32.6685 37.0808 30.774 37.8637 29.5618 36.8959C26.6486 34.9281 23.713 32.9795 20.837 30.9661C19.8949 30.0088 20.7685 28.6341 21.6099 27.9505C24.0093 25.5859 26.5539 23.5769 28.8279 21.0901C29.4413 19.6088 27.6289 20.8572 27.0311 21.2397C23.7463 23.5033 20.5419 25.9051 17.0787 27.8945C15.3097 28.8683 13.2479 28.0361 11.4797 27.4927C9.89428 26.8363 7.57106 26.175 8.93806 25.1741L8.93822 25.174Z"
                fill="white" />
              <defs>
                <linearGradient id="paint0_linear" x1="18.0028" y1="2.0016" x2="6.0028" y2="30"
                  gradientUnits="userSpaceOnUse">
                  <stop stop-color="#37AEE2" />
                  <stop offset="1" stop-color="#1E96C8" />
                </linearGradient>
              </defs>
            </svg>
          </a>
        <?php endif; ?>

        <?php if (!empty($vk)): ?>
          <a class="contacts__social-item" href="<?php echo esc_url($vk); ?>" target="_blank" rel="noopener">
            <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" clip-rule="evenodd"
                d="M16.6323 0H31.3677C44.8158 0 48 3.18419 48 16.6323V31.3677C48 44.8158 44.8158 48 31.3677 48H16.6323C3.18419 48 0 44.8158 0 31.3677V16.6323C0 3.18419 3.18419 0 16.6323 0Z"
                fill="" />
              <path fill-rule="evenodd" clip-rule="evenodd"
                d="M39.2322 15.3211C39.4693 14.5759 39.2322 14.0339 38.1821 14.0339H34.693C33.8123 14.0339 33.4058 14.5081 33.1687 15.0163C33.1687 15.0163 31.3733 19.3522 28.8666 22.1637C28.0536 22.9767 27.681 23.2477 27.2407 23.2477C27.0035 23.2477 26.6987 22.9767 26.6987 22.2315V15.2872C26.6987 14.4065 26.4277 14 25.6824 14H20.1948C19.6528 14 19.3141 14.4065 19.3141 14.813C19.3141 15.6599 20.5674 15.8631 20.7029 18.2343V23.3832C20.7029 24.5011 20.4997 24.7043 20.0593 24.7043C18.8737 24.7043 15.9944 20.3345 14.2668 15.355C13.928 14.3726 13.5893 14 12.7086 14H9.18559C8.16938 14 8 14.4743 8 14.9824C8 15.897 9.18559 20.5039 13.5215 26.6013C16.4009 30.7678 20.4997 33.0035 24.192 33.0035C26.4277 33.0035 26.6987 32.4954 26.6987 31.6486V28.4983C26.6987 27.482 26.9019 27.3127 27.6133 27.3127C28.1214 27.3127 29.036 27.5836 31.1023 29.5822C33.4735 31.9534 33.88 33.0374 35.2011 33.0374H38.6902C39.7064 33.0374 40.1807 32.5293 39.9097 31.5469C39.6048 30.5646 38.4531 29.1419 36.9626 27.4481C36.1496 26.4997 34.9301 25.4496 34.5575 24.9414C34.0494 24.264 34.1849 23.993 34.5575 23.3832C34.5237 23.3832 38.7918 17.3536 39.2322 15.3211Z"
                fill="white" />
            </svg>
          </a>
        <?php endif; ?>

        <?php if (!empty($ok)): ?>
          <a class="contacts__social-item" href="<?php echo esc_url($ok); ?>" target="_blank" rel="noopener">
            <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path
                d="M0 24C0 10.7452 10.7452 0 24 0C37.2548 0 48 10.7452 48 24C48 37.2548 37.2548 48 24 48C10.7452 48 0 37.2548 0 24Z"
                fill="" />
              <path
                d="M26.596 29.4403L30.1826 32.9028C30.9174 33.6106 30.9174 34.7601 30.1826 35.4686C29.4486 36.1771 28.259 36.1771 27.5257 35.4686L23.9993 32.0661L20.476 35.4686C20.1086 35.8225 19.6272 35.9996 19.1458 35.9996C18.6652 35.9996 18.1846 35.8225 17.8172 35.4686C17.0832 34.7601 17.0832 33.6113 17.8164 32.9028L21.4035 29.4403C20.0975 29.1531 18.838 28.6536 17.6779 27.951C16.7999 27.4167 16.5362 26.2972 17.0894 25.449C17.641 24.5996 18.8011 24.3439 19.6806 24.8783C22.3072 26.4732 25.6908 26.4736 28.3189 24.8783C29.1983 24.3439 30.3581 24.5996 30.9109 25.449C31.4641 26.2964 31.1996 27.4167 30.3216 27.951C29.1615 28.6543 27.902 29.1531 26.596 29.4403Z"
                fill="white" />
              <path fill-rule="evenodd" clip-rule="evenodd"
                d="M17.5678 18.1936C17.5678 21.6079 20.4454 24.3853 23.9837 24.3853C27.5228 24.3853 30.3996 21.6079 30.3996 18.1936C30.3996 14.7781 27.5228 12 23.9837 12C20.4454 12 17.5678 14.7781 17.5678 18.1936ZM26.6402 18.1936C26.6402 16.7795 25.4486 15.6297 23.9837 15.6297C22.5199 15.6297 21.3272 16.7795 21.3272 18.1936C21.3272 19.6065 22.5199 20.7571 23.9837 20.7571C25.4486 20.7571 26.6402 19.6065 26.6402 18.1936Z"
                fill="white" />
            </svg>
          </a>
        <?php endif; ?>
      </div>

    </div>
  </section>
  <div class="send">
    <div class="send__content">
      <div class="send__text send__text--1">

      </div>
      <div class="send__text send__text--2">

      </div>
      <button class="send__btn btn btn-reset" autofocus>OK</button>
    </div>
  </div>
</main>

<?php get_footer(); ?>