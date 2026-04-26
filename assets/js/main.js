/**
 * VISIONiQ Theme — Main JavaScript
 * Adapted from single-page HTML for WordPress multi-page usage.
 *
 * Features:
 *  A. Intersection Observer for reveal animations
 *  B. Counter animation
 *  C. Parallax hover tilt effect
 *  D. Magnetic hover effect
 *  E. Parallax scroll effect
 *  F. Desktop services dropdown
 *  G. Mobile menu
 *  H. Before/After sliders
 *  I. Portfolio filter
 *  J. Home tab switching
 *  K. Blob parallax on scroll
 *  L. Geometric shapes & particle generation
 */

(function () {
  'use strict';

  /* =========================================================================
     A. INTERSECTION OBSERVER — REVEAL ANIMATIONS
     Adds 'active' class to .reveal / .reveal-left / .reveal-right / .reveal-scale
     elements when they scroll into view. CSS transition-delay handles stagger.
     ========================================================================= */

  var revealObserver;

  function initRevealObservers() {
    if (revealObserver) revealObserver.disconnect();

    var bottomMargin = Math.max(Math.round(window.innerHeight * 0.75), 500);
    var topMargin = Math.max(Math.round(window.innerHeight * 0.2), 140);

    revealObserver = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('active');
            revealObserver.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.01, rootMargin: topMargin + 'px 0px ' + bottomMargin + 'px 0px' }
    );

    // In WP multi-page mode, observe every reveal element in the document
    document
      .querySelectorAll(
        '.reveal, .reveal-left, .reveal-right, .reveal-scale'
      )
      .forEach(function (el) {
        if (!el.classList.contains('active')) {
          revealObserver.observe(el);
        }
      });
  }

  /* =========================================================================
     B. COUNTER ANIMATION
     Animates .counter elements from 0 → data-target value.
     ========================================================================= */

  function initCounters() {
    var counters = document.querySelectorAll('.counter');
    if (!counters.length) return;

    var counterObserver = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            var el = entry.target;
            var target = parseInt(el.getAttribute('data-target'), 10);
            if (isNaN(target)) target = 0;
            var current = 0;
            var increment = target / 60;
            var timer = setInterval(function () {
              current += increment;
              if (current >= target) {
                current = target;
                clearInterval(timer);
              }
              el.textContent = Math.floor(current);
            }, 25);
            counterObserver.unobserve(el);
          }
        });
      },
      { threshold: 0.5 }
    );

    counters.forEach(function (c) {
      c.textContent = '0';
      counterObserver.observe(c);
    });
  }

  /* =========================================================================
     C. PARALLAX HOVER TILT EFFECT
     .tilt-card  → ±6 deg tilt + shine + scale(1.02)
     .liquid-glass (not .tilt-card) → subtle ±0.8 deg
     ========================================================================= */

  var tiltTicking = false;
  var activeTiltCard = null;

  document.addEventListener('mousemove', function (e) {
    // Tilt active on all pages
    if (!tiltTicking) {
      requestAnimationFrame(function () {
        // --- tilt-cards: stronger tilt + shine ---
        var tiltCards = document.querySelectorAll('.tilt-card');
        tiltCards.forEach(function (card) {
          var rect = card.getBoundingClientRect();
          var x = e.clientX - rect.left;
          var y = e.clientY - rect.top;
          if (x >= 0 && x <= rect.width && y >= 0 && y <= rect.height) {
            var cx = rect.width / 2;
            var cy = rect.height / 2;
            var rX = ((y - cy) / cy) * -6;
            var rY = ((x - cx) / cx) * 6;
            card.style.transform =
              'perspective(800px) rotateX(' +
              rX +
              'deg) rotateY(' +
              rY +
              'deg) translateZ(10px) scale(1.02)';
            card.style.transition = 'transform 0.1s ease-out';

            var shine = card.querySelector('.tilt-shine');
            if (shine) {
              shine.style.setProperty('--mx', (x / rect.width) * 100 + '%');
              shine.style.setProperty('--my', (y / rect.height) * 100 + '%');
            }
            activeTiltCard = card;
          } else if (activeTiltCard === card) {
            card.style.transform =
              'perspective(800px) rotateX(0deg) rotateY(0deg) translateZ(0px) scale(1)';
            card.style.transition =
              'transform 0.5s cubic-bezier(0.16,1,0.3,1)';
            activeTiltCard = null;
          }
        });

        // --- regular .liquid-glass: subtle ±0.8 deg (exclude no-tilt containers) ---
        var glassCards = document.querySelectorAll(
          '.liquid-glass:not(.tilt-card):not(.no-tilt):not(nav *):not(.liquid-glass-dark):not(.mobile-menu *)'
        );
        glassCards.forEach(function (card) {
          var rect = card.getBoundingClientRect();
          var x = e.clientX - rect.left;
          var y = e.clientY - rect.top;
          if (
            x > -50 &&
            x < rect.width + 50 &&
            y > -50 &&
            y < rect.height + 50
          ) {
            var cx = rect.width / 2;
            var cy = rect.height / 2;
            var rX = ((y - cy) / cy) * -0.8;
            var rY = ((x - cx) / cx) * 0.8;
            card.style.transform =
              'perspective(1000px) rotateX(' +
              rX +
              'deg) rotateY(' +
              rY +
              'deg)';
          }
        });

        tiltTicking = false;
      });
      tiltTicking = true;
    }
  });

  // Reset all tilts on mouse leave the viewport
  document.addEventListener('mouseleave', function () {
    // Tilt active on all pages
    document.querySelectorAll('.tilt-card').forEach(function (card) {
      card.style.transform =
        'perspective(800px) rotateX(0deg) rotateY(0deg) translateZ(0px) scale(1)';
      card.style.transition =
        'transform 0.5s cubic-bezier(0.16,1,0.3,1)';
    });
    document
      .querySelectorAll('.liquid-glass:not(.tilt-card):not(.no-tilt)')
      .forEach(function (card) {
        card.style.transform =
          'perspective(1000px) rotateX(0deg) rotateY(0deg)';
      });
    activeTiltCard = null;
  });

  /* =========================================================================
     D. MAGNETIC HOVER EFFECT
     .magnetic-hover elements smoothly follow the cursor within ±7px.
     ========================================================================= */

  document.querySelectorAll('.magnetic-hover').forEach(function (el) {
    var active = false;
    var targetX = 0;
    var targetY = 0;
    var currentX = 0;
    var currentY = 0;
    var rafId = null;

    function tick() {
      currentX += (targetX - currentX) * 0.18;
      currentY += (targetY - currentY) * 0.18;
      el.style.transform =
        'translate3d(' +
        currentX.toFixed(2) +
        'px,' +
        currentY.toFixed(2) +
        'px,0)';

      var stillMoving =
        Math.abs(targetX - currentX) > 0.05 ||
        Math.abs(targetY - currentY) > 0.05;
      if (active || stillMoving) {
        rafId = requestAnimationFrame(tick);
      } else {
        rafId = null;
      }
    }

    function ensureTicking() {
      if (!rafId) rafId = requestAnimationFrame(tick);
    }

    el.addEventListener('mouseenter', function () {
      active = true;
      ensureTicking();
    });

    el.addEventListener('mousemove', function (e) {
      if (!active) return;
      var x = e.offsetX - el.clientWidth / 2;
      var y = e.offsetY - el.clientHeight / 2;
      targetX = Math.max(-7, Math.min(7, x * 0.07));
      targetY = Math.max(-5, Math.min(5, y * 0.07));
      ensureTicking();
    });

    el.addEventListener('mouseleave', function () {
      active = false;
      targetX = 0;
      targetY = 0;
      ensureTicking();
    });
  });

  /* =========================================================================
     E. PARALLAX SCROLL EFFECT
     .parallax-img elements translate vertically on scroll.
     ========================================================================= */

  var parallaxTicking = false;
  window.addEventListener('scroll', function () {
    if (!parallaxTicking) {
      window.requestAnimationFrame(function () {
        var parallaxImgs = document.querySelectorAll('.parallax-img');
        parallaxImgs.forEach(function (img) {
          var rect = img.getBoundingClientRect();
          if (rect.top < window.innerHeight && rect.bottom > 0) {
            var offset = (rect.top / window.innerHeight) * 50;
            img.style.transform =
              'translateY(' + offset + 'px) scale(1.15)';
          }
        });
        parallaxTicking = false;
      });
      parallaxTicking = true;
    }
  });

  /* =========================================================================
     F. DESKTOP SERVICES DROPDOWN
     ========================================================================= */

  var desktopServicesAwayTimer = null;

  function setDesktopServicesOpen(isOpen) {
    var menu = document.getElementById('desktopServicesMenu');
    var toggle = document.getElementById('desktopServicesToggle');
    var dropdown = document.getElementById('desktopServicesDropdown');
    if (!menu || !toggle || !dropdown) return;

    menu.classList.toggle('open', isOpen);
    toggle.classList.toggle('open', isOpen);
    toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    dropdown.classList.toggle('open', isOpen);

    if (!isOpen && desktopServicesAwayTimer) {
      clearTimeout(desktopServicesAwayTimer);
      desktopServicesAwayTimer = null;
    }
  }

  function toggleDesktopServices(event) {
    if (event) {
      event.preventDefault();
      event.stopPropagation();
    }
    var dropdown = document.getElementById('desktopServicesDropdown');
    if (!dropdown) return;
    setDesktopServicesOpen(!dropdown.classList.contains('open'));
  }

  // Click outside to close
  document.addEventListener('click', function (event) {
    var menu = document.getElementById('desktopServicesMenu');
    if (!menu) return;
    if (!menu.contains(event.target)) setDesktopServicesOpen(false);
  });

  // Mousemove far-away detection with timer
  document.addEventListener('mousemove', function (event) {
    var menu = document.getElementById('desktopServicesMenu');
    var dropdown = document.getElementById('desktopServicesDropdown');
    if (!menu || !dropdown || !dropdown.classList.contains('open')) return;

    var menuRect = menu.getBoundingClientRect();
    var dropdownRect = dropdown.getBoundingClientRect();
    var areaLeft = Math.min(menuRect.left, dropdownRect.left);
    var areaRight = Math.max(menuRect.right, dropdownRect.right);
    var areaTop = Math.min(menuRect.top, dropdownRect.top);
    var areaBottom = Math.max(menuRect.bottom, dropdownRect.bottom);
    var marginX = 140;
    var marginTop = 90;
    var marginBottom = 150;
    var farAway =
      event.clientX < areaLeft - marginX ||
      event.clientX > areaRight + marginX ||
      event.clientY < areaTop - marginTop ||
      event.clientY > areaBottom + marginBottom;

    if (farAway) {
      if (!desktopServicesAwayTimer) {
        desktopServicesAwayTimer = setTimeout(function () {
          setDesktopServicesOpen(false);
        }, 120);
      }
    } else if (desktopServicesAwayTimer) {
      clearTimeout(desktopServicesAwayTimer);
      desktopServicesAwayTimer = null;
    }
  });

  // Escape key to close
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') setDesktopServicesOpen(false);
  });

  // Close dropdown when a service link is clicked (navigation will happen natively in WP)
  document
    .querySelectorAll('#desktopServicesDropdown a')
    .forEach(function (link) {
      link.addEventListener('click', function () {
        setDesktopServicesOpen(false);
      });
    });

  /* =========================================================================
     G. MOBILE MENU
     ========================================================================= */

  var mobileMenuAnimTimer = null;

  function setMobileMenuOpen(isOpen) {
    var menu = document.getElementById('mobileMenu');
    var toggle = document.getElementById('mobileToggle');
    var openIcon = document.getElementById('mobileIconOpen');
    var closeIcon = document.getElementById('mobileIconClose');
    if (!menu || !toggle) return;

    if (mobileMenuAnimTimer) {
      clearTimeout(mobileMenuAnimTimer);
      mobileMenuAnimTimer = null;
    }

    toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    toggle.setAttribute('aria-label', isOpen ? 'Cerrar men\u00fa' : 'Abrir men\u00fa');

    if (openIcon) openIcon.classList.toggle('hidden', isOpen);
    if (closeIcon) closeIcon.classList.toggle('hidden', !isOpen);

    if (isOpen) {
      menu.classList.remove('closing');
      menu.classList.add('opening');
      mobileMenuAnimTimer = setTimeout(function () {
        menu.classList.remove('opening');
        menu.classList.add('open');
        mobileMenuAnimTimer = null;
      }, 280);
    } else {
      var isVisible =
        menu.classList.contains('open') || menu.classList.contains('opening');
      if (!isVisible) {
        menu.classList.remove('closing');
        return;
      }
      menu.classList.remove('open', 'opening');
      menu.classList.add('closing');

      // Collapse services submenu
      var servicesToggle = document.getElementById('mobileServicesToggle');
      var servicesSubmenu = document.getElementById('mobileServicesSubmenu');
      if (servicesToggle) servicesToggle.classList.remove('open');
      if (servicesSubmenu) servicesSubmenu.classList.remove('open');

      mobileMenuAnimTimer = setTimeout(function () {
        menu.classList.remove('closing');
        mobileMenuAnimTimer = null;
      }, 200);
    }
  }

  function toggleMobileServices() {
    var toggle = document.getElementById('mobileServicesToggle');
    var submenu = document.getElementById('mobileServicesSubmenu');
    if (!toggle || !submenu) return;
    var willOpen = !submenu.classList.contains('open');
    submenu.classList.toggle('open', willOpen);
    toggle.classList.toggle('open', willOpen);
  }

  function toggleMobileMenu() {
    var menu = document.getElementById('mobileMenu');
    if (!menu) return;
    setMobileMenuOpen(!menu.classList.contains('open'));
  }

  // Mobile menu close on link click
  document.querySelectorAll('#mobileMenu a').forEach(function (link) {
    link.addEventListener('click', function () {
      setMobileMenuOpen(false);
    });
  });

  // Mobile menu close on outside click
  document.addEventListener('click', function (event) {
    var menu = document.getElementById('mobileMenu');
    var toggle = document.getElementById('mobileToggle');
    if (!menu || !toggle) return;
    if (!menu.contains(event.target) && !toggle.contains(event.target)) {
      setMobileMenuOpen(false);
    }
  });

  // Mobile toggle button
  var mobileToggleBtn = document.getElementById('mobileToggle');
  if (mobileToggleBtn) {
    mobileToggleBtn.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      toggleMobileMenu();
    });
  }

  // Mobile services submenu toggle
  var mobileServicesToggleBtn = document.getElementById('mobileServicesToggle');
  if (mobileServicesToggleBtn) {
    mobileServicesToggleBtn.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      toggleMobileServices();
    });
  }

  /* =========================================================================
     H. BEFORE / AFTER SLIDERS
     Initialises every [data-ba-slider] and [data-ba-mouse] element.
     Mouse / touch drag moves the comparison divider.
     ========================================================================= */

  function initBASliders() {
    document
      .querySelectorAll('[data-ba-slider], [data-ba-mouse]')
      .forEach(function (slider) {
        var isDragging = false;
        var divider = slider.querySelector('.ba-divider');
        var handle = slider.querySelector('.ba-handle');
        var afterImg = slider.querySelector('.ba-after-img');
        if (!divider || !handle || !afterImg) return;

        var beforeLabel = slider.querySelector('.ba-label-before');
        var afterLabel = slider.querySelector('.ba-label-after');
        if (!beforeLabel) {
          beforeLabel = document.createElement('span');
          beforeLabel.className = 'ba-label ba-label-before';
          beforeLabel.textContent = 'Antes';
          slider.appendChild(beforeLabel);
        }
        if (!afterLabel) {
          afterLabel = document.createElement('span');
          afterLabel.className = 'ba-label ba-label-after';
          afterLabel.textContent = 'Despu\u00e9s';
          slider.appendChild(afterLabel);
        }

        var currentPct = 50;
        var centerAnimRaf = null;

        function updateByPercent(pct) {
          var safePct = Math.max(0, Math.min(100, pct));
          currentPct = safePct;
          divider.style.left = safePct + '%';
          handle.style.left = safePct + '%';
          afterImg.style.clipPath =
            'inset(0 ' + (100 - safePct) + '% 0 0)';

          var beforeOpacity = Math.max(0, Math.min(1, (safePct - 3) / 24));
          var afterOpacity = Math.max(0, Math.min(1, (97 - safePct) / 24));
          beforeLabel.style.opacity = beforeOpacity.toFixed(2);
          afterLabel.style.opacity = afterOpacity.toFixed(2);
        }

        function updateByClientX(clientX) {
          var rect = slider.getBoundingClientRect();
          var pct = ((clientX - rect.left) / rect.width) * 100;
          updateByPercent(pct);
        }

        function stopCenterAnimation() {
          if (centerAnimRaf) {
            cancelAnimationFrame(centerAnimRaf);
            centerAnimRaf = null;
          }
        }

        function resetToCenterAnimated() {
          stopCenterAnimation();
          function step() {
            var next = currentPct + (50 - currentPct) * 0.14;
            updateByPercent(next);
            if (Math.abs(50 - currentPct) > 0.1) {
              centerAnimRaf = requestAnimationFrame(step);
            } else {
              updateByPercent(50);
              centerAnimRaf = null;
            }
          }
          centerAnimRaf = requestAnimationFrame(step);
        }

        updateByPercent(50);

        slider.addEventListener('mousemove', function (e) {
          stopCenterAnimation();
          if (window.matchMedia('(hover: hover)').matches)
            updateByClientX(e.clientX);
        });
        slider.addEventListener('mouseleave', function () {
          if (!isDragging) resetToCenterAnimated();
        });
        slider.addEventListener('click', function (e) {
          updateByClientX(e.clientX);
        });

        slider.addEventListener('mousedown', function (e) {
          isDragging = true;
          stopCenterAnimation();
          updateByClientX(e.clientX);
        });
        slider.addEventListener(
          'touchstart',
          function (e) {
            isDragging = true;
            stopCenterAnimation();
            updateByClientX(e.touches[0].clientX);
          },
          { passive: true }
        );
        window.addEventListener('mousemove', function (e) {
          if (isDragging) updateByClientX(e.clientX);
        });
        window.addEventListener(
          'touchmove',
          function (e) {
            if (isDragging) updateByClientX(e.touches[0].clientX);
          },
          { passive: true }
        );
        window.addEventListener('mouseup', function () {
          isDragging = false;
          if (!slider.matches(':hover')) resetToCenterAnimated();
        });
        window.addEventListener('touchend', function () {
          isDragging = false;
          resetToCenterAnimated();
        });
      });
  }

  /* =========================================================================
     I. PORTFOLIO FILTER
     Tab-based filtering for .portfolio-item elements.
     ========================================================================= */

  function filterPortfolio(cat, btn) {
    document
      .querySelectorAll('#portfolio .tab-btn')
      .forEach(function (b) {
        b.classList.remove('active-tab');
      });
    btn.classList.add('active-tab');

    document
      .querySelectorAll('.portfolio-item')
      .forEach(function (item) {
        if (cat === 'all' || item.dataset.cat.includes(cat)) {
          item.style.display = '';
          setTimeout(function () {
            item.style.opacity = '1';
          }, 10);
        } else {
          item.style.opacity = '0';
          setTimeout(function () {
            item.style.display = 'none';
          }, 300);
        }
      });
  }

  /* =========================================================================
     J. HOME TAB SWITCHING
     Switches between tab-content panels within a section.
     ========================================================================= */

  function switchHomeTab(tabId, btn) {
    var section = btn.closest('section');
    if (!section) return;

    section.querySelectorAll('.tab-btn').forEach(function (b) {
      b.classList.remove('active-tab');
    });
    section.querySelectorAll('.tab-content').forEach(function (c) {
      c.classList.remove('active-tab-content');
    });

    btn.classList.add('active-tab');
    var content = section.querySelector('#' + tabId);
    if (content) content.classList.add('active-tab-content');
  }

  /* =========================================================================
     K. BLOB PARALLAX ON SCROLL
     Subtle vertical movement of .blob decoration elements.
     ========================================================================= */

  var blobTicking = false;
  window.addEventListener('scroll', function () {
    if (!blobTicking) {
      requestAnimationFrame(function () {
        var scrollY = window.scrollY;
        document.querySelectorAll('.blob').forEach(function (blob, i) {
          var speed = 0.02 + i * 0.01;
          blob.style.transform = 'translateY(' + scrollY * speed + 'px)';
        });
        blobTicking = false;
      });
      blobTicking = true;
    }
  });

  /* =========================================================================
     L. GEOMETRIC SHAPES (particles removed)
     Creates floating shapes inside .ambient-bg
     ========================================================================= */

  function initGeometricShapes() {
    var ambientBg = document.querySelector('.ambient-bg');
    if (!ambientBg) return;

    // Add 4 floating geometric shapes (circles, squares, triangles via CSS)
    var shapes = [
      { class: 'geo-shape geo-shape-1', style: 'top:15%;left:10%;width:60px;height:60px;border:2px solid var(--t-card-border,rgba(26,46,80,0.07));border-radius:50%;' },
      { class: 'geo-shape geo-shape-2', style: 'top:60%;right:8%;width:40px;height:40px;border:2px solid var(--t-card-border,rgba(26,46,80,0.07));border-radius:8px;transform:rotate(45deg);' },
      { class: 'geo-shape geo-shape-3', style: 'bottom:20%;left:25%;width:50px;height:50px;border:2px solid var(--t-card-border,rgba(26,46,80,0.07));border-radius:30% 70% 70% 30% / 30% 30% 70% 70%;' },
      { class: 'geo-shape geo-shape-1', style: 'top:35%;right:20%;width:35px;height:35px;border:1.5px solid var(--t-card-border,rgba(26,46,80,0.07));border-radius:50%;animation-delay:-7s;' },
    ];
    shapes.forEach(function(s) {
      var el = document.createElement('div');
      el.className = s.class;
      el.setAttribute('style', s.style);
      ambientBg.appendChild(el);
    });

    // Particles removed
  }

  // Expose
  window.initGeometricShapes = initGeometricShapes;

  /* =========================================================================
     M. AJAX FORMS (CONTACT + QUOTE)
     Progressive enhancement: if fetch fails, native POST keeps working.
     ========================================================================= */

  function setFormFeedback(feedbackEl, isSuccess, message) {
    if (!feedbackEl) return;
    feedbackEl.textContent = message || '';
    feedbackEl.classList.remove(
      'hidden',
      'border-emerald-200',
      'bg-emerald-50',
      'text-emerald-700',
      'border-red-200',
      'bg-red-50',
      'text-red-700'
    );
    if (isSuccess) {
      feedbackEl.classList.add('border-emerald-200', 'bg-emerald-50', 'text-emerald-700');
    } else {
      feedbackEl.classList.add('border-red-200', 'bg-red-50', 'text-red-700');
    }
  }

  function initAjaxForms() {
    var forms = document.querySelectorAll('form[data-visioniq-form]');
    if (!forms.length) return;

    forms.forEach(function (form) {
      if (form.dataset.ajaxBound === '1') return;
      form.dataset.ajaxBound = '1';

      form.addEventListener('submit', function (event) {
        if (!window.fetch || !window.FormData || !window.visioniqData || !visioniqData.ajaxUrl) {
          return;
        }

        event.preventDefault();

        if (form.dataset.submitting === '1') return;
        form.dataset.submitting = '1';

        var feedbackEl = form.querySelector('[data-form-feedback]');
        var submitButton = form.querySelector('button[type="submit"], input[type="submit"]');
        var originalButtonLabel = submitButton ? submitButton.textContent : '';

        if (submitButton) {
          submitButton.disabled = true;
          submitButton.textContent = 'Enviando...';
          submitButton.classList.add('opacity-70', 'cursor-not-allowed');
        }

        var formData = new FormData(form);
        formData.set('action', 'visioniq_submit_form_ajax');

        fetch(visioniqData.ajaxUrl, {
          method: 'POST',
          credentials: 'same-origin',
          body: formData,
        })
          .then(function (response) {
            return response.json().catch(function () {
              return {};
            }).then(function (data) {
              return { ok: response.ok, data: data };
            });
          })
          .then(function (result) {
            var payload = result.data || {};
            var message = (payload.data && payload.data.message) || 'No se pudo procesar la solicitud.';

            if (!result.ok || payload.success !== true) {
              throw new Error(message);
            }

            setFormFeedback(feedbackEl, true, message);
            form.reset();
          })
          .catch(function (error) {
            setFormFeedback(feedbackEl, false, error.message || 'Error al enviar el formulario.');
          })
          .finally(function () {
            form.dataset.submitting = '0';
            if (submitButton) {
              submitButton.disabled = false;
              submitButton.textContent = originalButtonLabel;
              submitButton.classList.remove('opacity-70', 'cursor-not-allowed');
            }
          });
      });
    });
  }

  /* =========================================================================
     N. ESCAPE SHORTCODE SECTIONS FROM .prose CONTAINERS
     Moves .visioniq-shortcode-services and .visioniq-shortcode-section
     elements OUT of any .prose wrapper so Tailwind Typography cannot
     destroy their utility classes (shadows, borders, padding, etc.).
     ========================================================================= */

  function escapeShortcodesFromProse() {
    var parents = document.querySelectorAll('.prose, .prose-lg');
    parents.forEach(function (proseEl) {
      if (!proseEl.parentNode) return;
      var shortcodes = proseEl.querySelectorAll('[class*="visioniq-shortcode"]');
      shortcodes.forEach(function (sc) {
        // Move after the .prose parent so Tailwind utilities work correctly
        proseEl.parentNode.insertBefore(sc, proseEl.nextSibling);
      });
      // If prose is now empty (or only has whitespace), hide it
      var proseText = proseEl.textContent.trim();
      if (proseText === '' && !proseEl.querySelector('img, iframe, video, audio, blockquote, ul, ol, table, form')) {
        proseEl.style.display = 'none';
      }
    });
    // Re-init reveal observers for newly placed elements
    if (typeof initRevealObservers === 'function') initRevealObservers();
  }

  /* =========================================================================
     O. EXPOSE GLOBAL FUNCTIONS
     Some functions are called from inline HTML attributes (onclick etc.)
     so they must be available on the window object.
     ========================================================================= */

  window.setMobileMenuOpen = setMobileMenuOpen;
  window.toggleMobileMenu = toggleMobileMenu;
  window.toggleMobileServices = toggleMobileServices;
  window.toggleDesktopServices = toggleDesktopServices;
  window.setDesktopServicesOpen = setDesktopServicesOpen;
  window.filterPortfolio = filterPortfolio;
  window.switchHomeTab = switchHomeTab;

  /* =========================================================================
     P. PER-PAGE SETTINGS CHECK
     ========================================================================= */

  function checkPageSettings() {
    var body = document.body;
    var disableAnimations = body.classList.contains('no-animations');
    var disableParallax   = body.classList.contains('no-parallax');

    if (disableAnimations) {
      // Skip reveal observers — make all reveal elements visible immediately
      document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale').forEach(function(el) {
        el.classList.add('active');
      });
      // Disable tilt effects
      document.documentElement.classList.add('animations-disabled');
    }

    if (disableParallax) {
      document.documentElement.classList.add('parallax-disabled');
    }
  }

  /* =========================================================================
     Q. DOMContentLoaded — INIT EVERYTHING
     ========================================================================= */

  document.addEventListener('DOMContentLoaded', function () {
    checkPageSettings();
    initRevealObservers();
    initCounters();
    initBASliders();
    initGeometricShapes();
    initAjaxForms();
    escapeShortcodesFromProse();
  });

  // Also run immediately if DOM is already loaded (e.g. script loaded in footer)
  if (document.readyState !== 'loading') {
    checkPageSettings();
    initRevealObservers();
    initCounters();
    initBASliders();
    initGeometricShapes();
    initAjaxForms();
    escapeShortcodesFromProse();
  }
})();
