
(function () {
  const $ = (s, r = document) => r.querySelector(s);

  
  const MSG = {
    name: 'Введіть коректне імʼя: лише букви, не більше одного пробілу.',
    phone: 'Введіть коректний міжнародний номер (+ та 7–15 цифр).',
    email: 'Введіть коректний e-mail.'
  };

  
  const NAME_RE = /^(?! )[A-Za-zА-Яа-яІіЇїЄєҐґ]+(?: [A-Za-zА-Яа-яІіЇїЄєҐґ]+)?$/u;
  const PHONE_RE = /^\+?[1-9]\d{6,14}$/;
  const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  const ready = (fn) =>
    document.readyState === 'loading'
      ? document.addEventListener('DOMContentLoaded', fn, { once: true })
      : fn();

 
  function setCookie(name, val, days = 30) {
    const d = new Date(); d.setTime(d.getTime() + days * 864e5);
    document.cookie = `${name}=${encodeURIComponent(val || '')}; path=/; expires=${d.toUTCString()}`;
  }
  function getCookie(name) {
    const m = document.cookie.match(new RegExp('(?:^|; )' + name + '=([^;]*)'));
    return m ? decodeURIComponent(m[1]) : '';
  }
  const getParam = (p) => new URLSearchParams(location.search).get(p) || '';

  
  function ensureModal() {
    if ($('#rgb-thanks-modal')) return;

    
    const IMG_BASE = (window.rgbCta && rgbCta.imgBase) || '';

    const m = document.createElement('div');
    m.id = 'rgb-thanks-modal';
    m.setAttribute('aria-hidden', 'true');
    m.innerHTML = `
      <div class="rgb-modal__backdrop" data-rgb-close></div>
      <div class="rgb-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="rgb-thanks-title">
        <button class="rgb-modal__close-text" type="button" data-rgb-close>Закрити</button>
        <button class="rgb-modal__close" type="button" aria-label="Закрити" data-rgb-close>×</button>

        <div class="rgb-modal__icon">
          <img src="${IMG_BASE}Frame-74.png" alt="" width="62" height="62" loading="lazy" decoding="async">
        </div>

        <div class="rgb-modal__subtitle">Ваш запит надіслано</div>
        <h3 id="rgb-thanks-title" class="rgb-modal__title">Дякуємо, що довіряєте!</h3>
      </div>`;
    document.body.appendChild(m);

    m.addEventListener('click', (e) => { if (e.target.hasAttribute('data-rgb-close')) hideModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') hideModal(); });
  }
  let hideTimer = null;
  function showModal() {
    ensureModal();
    const m = $('#rgb-thanks-modal'); if (!m) return;
    m.classList.add('is-open');
    m.setAttribute('aria-hidden', 'false');
    document.documentElement.classList.add('rgb-modal-open');
    document.body.classList.add('rgb-modal-open');
    clearTimeout(hideTimer);
    hideTimer = setTimeout(() => hideModal(), 30000);
  }
  function hideModal() {
    const m = $('#rgb-thanks-modal'); if (!m) return;
    m.classList.remove('is-open');
    m.setAttribute('aria-hidden', 'true');
    document.documentElement.classList.remove('rgb-modal-open');
    document.body.classList.remove('rgb-modal-open');
    clearTimeout(hideTimer);
  }

  
  function setFieldError(input, message) {
    if (!input) return;
    const group = input.closest('.rgb-field') || input.parentElement;
    let box = group && group.querySelector('.rgb-error');

  
    if (!box) {
      box = document.createElement('span');
      box.className = 'rgb-error';
      const wrap = input.closest('.wpcf7-form-control-wrap');
      (wrap && wrap.parentNode ? wrap : input).after(box);
    }

    if (message) {
      input.classList.add('wpcf7-not-valid');
      input.setAttribute('aria-invalid', 'true');
      box.textContent = message;
    } else {
      input.classList.remove('wpcf7-not-valid');
      input.removeAttribute('aria-invalid');
      box.textContent = '';
    }
  }


  function toggleBusy(form, on) {
    const btn = form && form.querySelector('#rgb_submit');
    const spin = form && form.querySelector('.rgb-actions .rgb-spinner');
    if (!btn || !spin) return;
    if (on) {
      btn.setAttribute('disabled', 'disabled');
      spin.classList.add('is-active');   
    } else {
      btn.removeAttribute('disabled');
      spin.classList.remove('is-active'); 
    }
  }

  
  ready(() => {
    ensureModal();

    
    ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'].forEach(k => {
      const v = getParam(k); if (v) setCookie(k, v);
    });

    const name = $('#rgb_name');
    const phone = $('#rgb_phone');
    const email = $('#rgb_email');

  
    if (name) {
      name.addEventListener('beforeinput', (e) => {
        if (e.data === ' ' && name.selectionStart === 0) e.preventDefault();
      });
      name.addEventListener('input', () => {
        let v = name.value.replace(/\s+/g, ' ');
        const parts = v.trimStart().split(' ').filter(Boolean);
        if (parts.length > 2) v = parts.slice(0, 2).join(' ');
        if (v.startsWith(' ')) v = v.trimStart();
        name.value = v;
        setFieldError(name, NAME_RE.test(name.value) ? '' : MSG.name);
      });
      name.addEventListener('blur', () =>
        setFieldError(name, NAME_RE.test(name.value) ? '' : MSG.name)
      );
    }

   
    if (phone) {
      phone.setAttribute('pattern', '^[+]?([1-9][0-9]{6,14})$');
      phone.setAttribute('title', 'Міжнародний номер, 7–15 цифр, можна починати з +');
      phone.addEventListener('input', () => {
        let v = phone.value.replace(/[^\d+]/g, '');
        v = v.replace(/\+/g, (m, i) => (i === 0 ? '+' : ''));
        phone.value = v;
        setFieldError(phone, PHONE_RE.test(v) ? '' : MSG.phone);
      });
      phone.addEventListener('blur', () =>
        setFieldError(phone, PHONE_RE.test(phone.value) ? '' : MSG.phone)
      );
    }

    
    if (email) {
      email.setAttribute('required', 'required');
      const check = () => {
        const v = email.value.trim();
        setFieldError(email, (v !== '' && EMAIL_RE.test(v)) ? '' : MSG.email);
      };
      email.addEventListener('input', check);
      email.addEventListener('blur', check);
    }
  });

 
  document.addEventListener('wpcf7beforesubmit', (e) => {
    const form = e.target;
    ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'].forEach(k => {
      const el = form.querySelector('#' + k);
      if (el) el.value = getCookie(k) || getParam(k) || '';
    });
    toggleBusy(form, true);
  });

  
  document.addEventListener('wpcf7invalid', (e) => {
    const form = e.target;

   
    form.querySelectorAll('.wpcf7-not-valid-tip').forEach(t => t.style.display = 'none');

   
    form.querySelectorAll('.rgb-error').forEach(n => n.textContent = '');
    form.querySelectorAll('input,textarea,select').forEach(el => {
      el.classList.remove('wpcf7-not-valid');
      el.removeAttribute('aria-invalid');
    });

    const fields = e.detail?.apiResponse?.invalidFields || [];
    let firstBad = null;

    fields.forEach(f => {
      const wrap = form.querySelector(f.into);
      const input = wrap ? wrap.querySelector('input,textarea,select') : null;
      if (!input) return;

      const message =
        (f.message && String(f.message).trim()) ||
        (input.name === 'your-name' ? MSG.name :
          input.name === 'your-phone' ? MSG.phone :
            input.name === 'your-email' ? MSG.email : 'Заповніть поле коректно.');

      setFieldError(input, message);
      if (!firstBad) firstBad = input;
    });

    if (firstBad) {
      firstBad.focus({ preventScroll: false });
      firstBad.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    toggleBusy(form, false);
  });

 
  document.addEventListener('wpcf7mailsent', (e) => {
    toggleBusy(e.target, false);
    showModal();
  });

  
  document.addEventListener('wpcf7submit', (e) => { toggleBusy(e.target, false); if (e.detail?.status === 'mail_sent') showModal(); });
  document.addEventListener('wpcf7mailfailed', (e) => { toggleBusy(e.target, false); });
  document.addEventListener('wpcf7spam', (e) => { toggleBusy(e.target, false); });

})();
