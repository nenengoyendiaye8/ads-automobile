(function () {
  'use strict';

  const CART_KEY = 'ads_auto_cart_v1';
  let activeQuote = null;
  let holdTimerInterval = null;

  function formatFCFA(n) {
    return Math.round(Number(n || 0)).toLocaleString('fr-FR') + ' FCFA';
  }

  function getCart() {
    try {
      return JSON.parse(localStorage.getItem(CART_KEY) || '[]');
    } catch (e) {
      return [];
    }
  }

  function saveCart(items) {
    localStorage.setItem(CART_KEY, JSON.stringify(items));
    updateCartBadge();
  }

  function updateCartBadge() {
    const el = document.getElementById('ads-cart-count');
    if (el) {
      el.textContent = getCart().length;
    }
  }

  function defaultDates() {
    const t1 = new Date(Date.now() + 86400000).toISOString().split('T')[0];
    const t2 = new Date(Date.now() + 4 * 86400000).toISOString().split('T')[0];
    return { t1, t2 };
  }

  window.ADSApp = {
    openRentalModal: function (vehicleId, title) {
      const modal = document.getElementById('ads-rental-modal');
      if (!modal) return;
      document.getElementById('ads-m-vehicle-id').value = vehicleId;
      document.getElementById('ads-modal-vehicle-title').textContent = title;

      const d = defaultDates();
      const locStart = document.getElementById('loc-start');
      const locEnd = document.getElementById('loc-end');
      document.getElementById('ads-m-start').value = (locStart && locStart.value) ? locStart.value : d.t1;
      document.getElementById('ads-m-end').value = (locEnd && locEnd.value) ? locEnd.value : d.t2;

      modal.classList.add('open');
      this.refreshRentalQuote();
    },

    closeRentalModal: function () {
      const modal = document.getElementById('ads-rental-modal');
      if (modal) modal.classList.remove('open');
    },

    setQuickDates: function (days) {
      const start = new Date(Date.now() + 86400000);
      const end = new Date(start.getTime() + days * 86400000);
      document.getElementById('ads-m-start').value = start.toISOString().split('T')[0];
      document.getElementById('ads-m-end').value = end.toISOString().split('T')[0];
      this.refreshRentalQuote();
    },

    toggleCustomAddress: function () {
      const p = document.getElementById('ads-m-pickup').value;
      const r = document.getElementById('ads-m-return').value;
      const wrap = document.getElementById('ads-m-custom-addr-wrap');
      if (wrap) {
        wrap.style.display = (p.indexOf('Adresse') !== -1 || r.indexOf('Adresse') !== -1) ? 'block' : 'none';
      }
      this.refreshRentalQuote();
    },

    toggleDriverOptions: function () {
      const isDriver = document.getElementById('ads-m-driver-sel').value === '1';
      const wrap = document.getElementById('ads-m-driver-zone-wrap');
      if (wrap) wrap.style.display = isDriver ? 'block' : 'none';
      this.refreshRentalQuote();
    },

    toggleDriverLodging: function () {
      const zone = document.getElementById('ads-m-driver-zone').value;
      const wrap = document.getElementById('ads-m-lodging-wrap');
      if (wrap) wrap.style.display = (zone === 'hors_dakar') ? 'block' : 'none';
    },

    refreshRentalQuote: async function () {
      const vehicleId = document.getElementById('ads-m-vehicle-id').value;
      const startDate = document.getElementById('ads-m-start').value;
      const endDate = document.getElementById('ads-m-end').value;
      const startTime = document.getElementById('ads-m-start-time').value;
      const endTime = document.getElementById('ads-m-end-time').value;
      const pickup = document.getElementById('ads-m-pickup').value;
      const returnLoc = document.getElementById('ads-m-return').value;
      const pickupAddr = document.getElementById('ads-m-pickup-address') ? document.getElementById('ads-m-pickup-address').value : '';
      const insurance = document.getElementById('ads-m-insurance').value;
      const driver = document.getElementById('ads-m-driver-sel').value === '1';
      const driverZone = document.getElementById('ads-m-driver-zone') ? document.getElementById('ads-m-driver-zone').value : 'dakar';
      const driverLodging = document.getElementById('ads-m-driver-lodging') ? document.getElementById('ads-m-driver-lodging').value : 'client';
      const gps = document.getElementById('ads-m-gps').checked;
      const babySeat = document.getElementById('ads-m-baby').checked;

      const resBox = document.getElementById('ads-m-quote-result');
      const errBox = document.getElementById('ads-m-quote-error');
      const proceedBtn = document.getElementById('ads-m-proceed-btn');
      const tiersBox = document.getElementById('ads-m-tiers');

      if (!vehicleId || !startDate || !endDate) return;

      try {
        const resp = await fetch(ADS_CONFIG.restUrl + 'quote', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            vehicle_id: Number(vehicleId),
            start_date: startDate,
            end_date: endDate,
            start_time: startTime,
            end_time: endTime,
            pickup_location: pickup,
            return_location: returnLoc,
            pickup_address: pickupAddr,
            insurance: insurance,
            driver: driver,
            driver_zone: driverZone,
            driver_lodging: driverLodging,
            gps: gps,
            baby_seat: babySeat
          })
        });
        const data = await resp.json();
        if (!resp.ok) {
          resBox.style.display = 'none';
          errBox.style.display = 'block';
          errBox.textContent = data.message || 'Dates indisponibles.';
          proceedBtn.disabled = true;
          activeQuote = null;
          return;
        }

        if (tiersBox) {
          tiersBox.style.display = 'grid';
          document.getElementById('tier-1d').textContent = formatFCFA(data.daily_rate);
          document.getElementById('tier-7d').textContent = data.tier_week_total;
          document.getElementById('tier-7d-save').textContent = 'Économie ' + data.tier_week_saving;
          document.getElementById('tier-30d').textContent = data.tier_month_total;
          document.getElementById('tier-30d-save').textContent = 'Économie ' + data.tier_month_saving;
        }

        errBox.style.display = 'none';
        proceedBtn.disabled = false;
        activeQuote = {
          type: 'location',
          vehicle_id: Number(vehicleId),
          title: document.getElementById('ads-modal-vehicle-title').textContent,
          start_date: startDate,
          end_date: endDate,
          start_time: startTime,
          end_time: endTime,
          pickup_location: pickup,
          return_location: returnLoc,
          pickup_address: pickupAddr,
          insurance: insurance,
          driver: driver,
          driver_zone: driverZone,
          driver_lodging: driverLodging,
          gps: gps,
          baby_seat: babySeat,
          total: data.total,
          acompte_50: data.acompte_50,
          solde_restant: data.solde_restant,
          days: data.days,
          deposit: data.deposit
        };

        let html = '<div class="ads-quote-row"><span>Durée (' + data.days + ' jours × ' + formatFCFA(data.daily_rate) + ')</span><strong>' + formatFCFA(data.base_subtotal) + '</strong></div>';
        if (data.discount_amount > 0) {
          html += '<div class="ads-quote-row" style="color:#059669;"><span>Remise longue durée (-' + data.discount_rate + '%)</span><strong>-' + formatFCFA(data.discount_amount) + '</strong></div>';
        }
        if (data.driver_fee > 0) html += '<div class="ads-quote-row"><span>Option Chauffeur</span><strong>' + formatFCFA(data.driver_fee) + '</strong></div>';
        if (data.insurance_fee > 0) html += '<div class="ads-quote-row"><span>Assurance</span><strong>' + formatFCFA(data.insurance_fee) + '</strong></div>';
        if (data.aibd_fee > 0) html += '<div class="ads-quote-row"><span>Livraison / Restitution AIBD</span><strong>' + formatFCFA(data.aibd_fee) + '</strong></div>';
        if (data.gps_fee + data.baby_seat_fee > 0) html += '<div class="ads-quote-row"><span>Options (GPS / Siège)</span><strong>' + formatFCFA(data.gps_fee + data.baby_seat_fee) + '</strong></div>';
        html += '<div class="ads-quote-row ads-quote-total"><span>Total Location</span><span>' + data.formatted_total + '</span></div>';
        html += '<div class="ads-quote-row" style="color:#0b4ea2; font-weight:700;"><span>Acompte 50% à la confirmation</span><span>' + data.formatted_acompte + '</span></div>';
        html += '<div class="ads-quote-row" style="color:#5b677a;"><span>Solde à la remise des clés</span><span>' + data.formatted_solde + '</span></div>';
        html += '<div style="font-size:12px; color:#5b677a; margin-top:4px;">Caution remboursable à la restitution : ' + formatFCFA(data.deposit) + '</div>';

        resBox.innerHTML = html;
        resBox.style.display = 'block';
        proceedBtn.textContent = 'Réserver pour ' + data.formatted_total + ' →';
      } catch (e) {
        errBox.style.display = 'block';
        errBox.textContent = 'Erreur de connexion au moteur de calcul.';
      }
    },

    proceedRentalToCheckout: function () {
      if (!activeQuote) return;
      saveCart([activeQuote]);
      window.location.href = ADS_CONFIG.commandeUrl;
    },

    addSaleToCart: function (vehicleId, title, price, image) {
      saveCart([{
        type: 'vente',
        vehicle_id: Number(vehicleId),
        title: title,
        total: Number(price),
        image: image
      }]);
      window.location.href = ADS_CONFIG.commandeUrl;
    },

    clearCart: function () {
      saveCart([]);
      this.renderCheckoutCart();
    },

    startHoldTimer: function () {
      const banner = document.getElementById('ads-hold-timer-banner');
      const display = document.getElementById('ads-hold-countdown');
      if (!banner || !display) return;
      banner.style.display = 'flex';
      let sec = 600;
      if (holdTimerInterval) clearInterval(holdTimerInterval);
      holdTimerInterval = setInterval(function () {
        sec--;
        if (sec <= 0) {
          clearInterval(holdTimerInterval);
          display.textContent = '00:00';
          return;
        }
        const m = String(Math.floor(sec / 60)).padStart(2, '0');
        const s = String(sec % 60).padStart(2, '0');
        display.textContent = m + ':' + s;
      }, 1000);
    },

    renderCheckoutCart: function () {
      const container = document.getElementById('ads-cart-items-list');
      if (!container) return;
      const cart = getCart();
      if (!cart.length) {
        container.innerHTML = '<div class="ads-alert" style="background:#f8fafc; border:1px solid #e2e8f0;">Votre dossier est vide. <a href="' + ADS_CONFIG.locationUrl + '" style="color:#0b4ea2; text-decoration:underline;">Choisir un véhicule à louer</a> ou <a href="' + ADS_CONFIG.venteUrl + '" style="color:#0b4ea2; text-decoration:underline;">voir les voitures à vendre</a>.</div>';
        return;
      }

      this.startHoldTimer();
      let html = '';
      cart.forEach(function (item) {
        html += '<div style="border-bottom:1px solid #e2e8f0; padding-bottom:14px; margin-bottom:14px;">';
        html += '<div style="font-size:11px; font-weight:800; color:#f26522; text-transform:uppercase;">' + (item.type === 'vente' ? 'Achat / Réservation Vente' : 'Location de Véhicule') + '</div>';
        html += '<div style="font-size:18px; font-weight:800; color:#061121; margin:4px 0;">' + item.title + '</div>';
        if (item.type === 'location') {
          html += '<div style="font-size:13px; color:#5b677a;">Du ' + item.start_date + ' (' + (item.start_time || '09:00') + ') au ' + item.end_date + ' (' + (item.end_time || '09:00') + ') • ' + item.days + ' jours</div>';
          html += '<div style="font-size:13px; color:#5b677a;">Retrait : ' + item.pickup_location + ' • Retour : ' + (item.return_location || item.pickup_location) + '</div>';
          if (item.driver) {
            html += '<div style="font-size:13px; color:#5b677a;">Avec chauffeur (' + (item.driver_zone === 'hors_dakar' ? 'Hors Dakar' : 'Dakar') + ')</div>';
          }
          html += '<div style="font-size:20px; font-weight:800; color:#0b4ea2; margin-top:8px;">Total : ' + formatFCFA(item.total) + '</div>';
          html += '<div style="font-size:13px; color:#059669; font-weight:700;">Acompte 50% à la confirmation : ' + formatFCFA(item.acompte_50 || item.total * 0.5) + '</div>';
        } else {
          html += '<div style="font-size:20px; font-weight:800; color:#0b4ea2; margin-top:8px;">' + formatFCFA(item.total) + '</div>';
        }
        html += '</div>';
      });
      container.innerHTML = html;
    },

    submitCheckout: async function () {
      const cart = getCart();
      const fb = document.getElementById('chk-feedback');
      if (!cart.length) {
        fb.innerHTML = '<div class="ads-alert ads-alert-error">Veuillez sélectionner un véhicule avant de valider.</div>';
        return;
      }

      const item = cart[0];
      const fd = new FormData();
      Object.keys(item).forEach(function (k) {
        fd.append(k, item[k]);
      });
      fd.append('customer_name', document.getElementById('chk-name').value);
      fd.append('customer_phone', document.getElementById('chk-phone').value);
      fd.append('customer_email', document.getElementById('chk-email').value);
      fd.append('payment_method', document.getElementById('chk-payment').value);
      fd.append('notes', document.getElementById('chk-notes').value);

      const cniInput = document.getElementById('chk-cni');
      const permisInput = document.getElementById('chk-permis');
      if (cniInput && cniInput.files[0]) fd.append('cni_file', cniInput.files[0]);
      if (permisInput && permisInput.files[0]) fd.append('permis_file', permisInput.files[0]);

      const btn = document.getElementById('chk-submit-btn');
      btn.disabled = true;
      btn.textContent = 'Validation en cours...';

      try {
        const resp = await fetch(ADS_CONFIG.restUrl + 'book', {
          method: 'POST',
          body: fd
        });
        const data = await resp.json();
        if (!resp.ok) {
          fb.innerHTML = '<div class="ads-alert ads-alert-error">' + (data.message || 'Erreur lors de la validation.') + '</div>';
          btn.disabled = false;
          btn.textContent = 'Valider ma demande';
          return;
        }

        saveCart([]);
        if (holdTimerInterval) clearInterval(holdTimerInterval);
        const waText = encodeURIComponent('Bonjour ADS AUTOMOBILE, je viens de confirmer le dossier ' + data.reference + ' (' + data.summary + ') - Total: ' + data.formatted_total);
        document.getElementById('ads-checkout-container').innerHTML =
          '<div style="background:#fff; border:2px solid #059669; border-radius:16px; padding:36px; text-align:center; max-width:720px; margin:0 auto;">' +
          '<div style="font-size:13px; font-weight:800; color:#059669; text-transform:uppercase;">Dossier Confirmé</div>' +
          '<h2 style="font-size:30px; margin:8px 0;">Référence : ' + data.reference + '</h2>' +
          '<p style="color:#5b677a;">' + data.summary + '</p>' +
          '<div style="font-size:24px; font-weight:800; color:#061121; margin:16px 0;">' + data.formatted_total + '</div>' +
          (data.acompte_50 > 0 ? '<div style="font-size:15px; color:#0b4ea2; font-weight:700; margin-bottom:12px;">Acompte 50% à régler : ' + data.formatted_acompte + '</div>' : '') +
          '<p style="font-size:14px; color:#5b677a;">Un conseiller ADS AUTOMOBILE vous contacte immédiatement au <strong>' + data.customer_phone + '</strong>.</p>' +
          '<div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap; margin-top:24px;">' +
          '<a href="https://wa.me/221776430262?text=' + waText + '" target="_blank" class="ads-btn ads-btn-primary">Envoyer mon bon sur WhatsApp</a>' +
          '<button type="button" class="ads-btn ads-btn-outline" onclick="window.print()">Imprimer le reçu</button>' +
          '</div></div>';
      } catch (e) {
        fb.innerHTML = '<div class="ads-alert ads-alert-error">Erreur réseau.</div>';
        btn.disabled = false;
        btn.textContent = 'Valider ma demande';
      }
    },

    loadFilteredVehicles: async function (mode) {
      const gridId = mode === 'vente' ? 'ads-vente-grid' : 'ads-location-grid';
      const grid = document.getElementById(gridId);
      if (!grid) return;

      const params = new URLSearchParams({ mode: mode });
      if (mode === 'location') {
        const s = document.getElementById('loc-start').value;
        const e = document.getElementById('loc-end').value;
        const c = document.getElementById('loc-cat').value;
        const t = document.getElementById('loc-trans').value;
        const m = document.getElementById('loc-max').value;
        if (s) params.set('start_date', s);
        if (e) params.set('end_date', e);
        if (c) params.set('category', c);
        if (t) params.set('transmission', t);
        if (m && m !== '0') params.set('max_price', m);
      } else {
        const c = document.getElementById('vente-cat').value;
        const f = document.getElementById('vente-fuel').value;
        const t = document.getElementById('vente-trans').value;
        const m = document.getElementById('vente-max').value;
        if (c) params.set('category', c);
        if (f) params.set('fuel', f);
        if (t) params.set('transmission', t);
        if (m && m !== '0') params.set('max_price', m);
      }

      grid.innerHTML = '<p>Mise à jour du parc en cours...</p>';
      const resp = await fetch(ADS_CONFIG.restUrl + 'vehicles?' + params.toString());
      const list = await resp.json();
      if (!list.length) {
        grid.innerHTML = '<p>Aucun véhicule ne correspond à ces critères.</p>';
        return;
      }

      grid.innerHTML = list.map(function (v) {
        const badgeText = mode === 'vente' ? v.meta.condition : (v.date_available ? 'Disponible' : 'Indisponible aux dates');
        const badgeCls = mode === 'vente' ? 'ads-badge-orange' : (v.date_available ? 'ads-badge-green' : 'ads-badge-red');
        const priceMain = mode === 'vente' ? v.formatted_sale_price : v.formatted_daily_rate;
        const priceSub = mode === 'vente' ? 'Prix de vente TTC' : 'par jour • Caution ' + formatFCFA(v.meta.deposit);
        const thirdSpecLabel = mode === 'vente' ? 'Kilométrage' : 'Places';
        const thirdSpecVal = mode === 'vente' ? Number(v.meta.mileage).toLocaleString('fr-FR') + ' km' : v.meta.seats + ' places';
        const safeTitle = v.title.replace(/'/g, "\\'");

        const actionBtn = mode === 'vente'
          ? '<button type="button" class="ads-btn ads-btn-primary ads-btn-sm" onclick="ADSApp.addSaleToCart(' + v.id + ', \'' + safeTitle + '\', ' + v.meta.sale_price + ', \'' + v.image + '\')">Acheter</button>'
          : '<button type="button" class="ads-btn ads-btn-primary ads-btn-sm" onclick="ADSApp.openRentalModal(' + v.id + ', \'' + safeTitle + '\')">Louer</button>';

        return '<article class="ads-card">' +
          '<div class="ads-card-media"><a href="' + v.permalink + '"><img src="' + v.image + '" alt="' + v.title + '" /></a><span class="ads-badge ' + badgeCls + '">' + badgeText + '</span></div>' +
          '<div class="ads-card-body">' +
          '<div class="ads-card-cat">' + (v.categories[0] || 'Véhicule') + ' • ' + v.meta.year + '</div>' +
          '<h3 class="ads-card-title"><a href="' + v.permalink + '">' + v.title + '</a></h3>' +
          '<div class="ads-specs-row"><div><span>Boîte</span><strong>' + v.meta.transmission + '</strong></div><div><span>Carburant</span><strong>' + v.meta.fuel + '</strong></div><div><span>' + thirdSpecLabel + '</span><strong>' + thirdSpecVal + '</strong></div></div>' +
          '<div class="ads-card-footer"><div class="ads-price-block"><div class="ads-price-main ads-num">' + priceMain + '</div><div class="ads-price-sub">' + priceSub + '</div></div>' +
          '<div class="ads-card-actions">' + actionBtn + '<a href="' + v.permalink + '" class="ads-btn ads-btn-outline ads-btn-sm">Détails</a></div></div>' +
          '</div></article>';
      }).join('');
    },

    calcFinancing: function () {
      const p = Number(document.getElementById('fin-price').value || 0);
      const down = Number(document.getElementById('fin-down').value || 30);
      const months = Number(document.getElementById('fin-months').value || 24);
      const financed = p * (1 - down / 100);
      const monthly = (financed * 1.08) / months;
      document.getElementById('fin-result').textContent = formatFCFA(monthly) + ' / mois';
    },

    selectFixedRoute: function (routeLabel, price) {
      const box = document.getElementById('ads-transport-box');
      const parts = routeLabel.split('↔');
      if (parts.length === 2) {
        document.getElementById('tr-origin').value = parts[0].trim();
        document.getElementById('tr-dest').value = parts[1].trim();
      }
      const sel = document.getElementById('tr-tier');
      for (let i = 0; i < sel.options.length; i++) {
        if (sel.options[i].value.indexOf(routeLabel.split(' ')[2] || routeLabel) !== -1) {
          sel.selectedIndex = i;
          break;
        }
      }
      document.getElementById('tr-price-display').textContent = formatFCFA(price);
      if (box) box.scrollIntoView({ behavior: 'smooth' });
    },

    updateTransportPrice: function () {
      const sel = document.getElementById('tr-tier');
      const price = sel.options[sel.selectedIndex].getAttribute('data-price');
      document.getElementById('tr-price-display').textContent = formatFCFA(price);
    },

    calcInsurance: function () {
      const formula = document.getElementById('ins-formula').value;
      const cvMult = Number(document.getElementById('ins-cv').value || 1);
      const months = Number(document.getElementById('ins-duration').value || 12);
      let base = 45000;
      if (formula === 'Tiers Complet') base = 95000;
      if (formula === 'Tous Risques') base = 185000;
      const discount = months === 12 ? 0.9 : 1;
      const est = Math.round(base * cvMult * (months / 12) * discount);
      document.getElementById('ins-price-display').textContent = formatFCFA(est);
      return est;
    },

    submitServiceBooking: async function (type) {
      const fd = new FormData();
      fd.append('type', type);
      let fbId = '';

      if (type === 'transport') {
        const sel = document.getElementById('tr-tier');
        fd.append('service_tier', sel.value);
        fd.append('estimated_price', Number(sel.options[sel.selectedIndex].getAttribute('data-price')));
        fd.append('origin', document.getElementById('tr-origin').value);
        fd.append('destination', document.getElementById('tr-dest').value);
        fd.append('customer_name', document.getElementById('tr-name').value);
        fd.append('customer_phone', document.getElementById('tr-phone').value);
        fd.append('notes', document.getElementById('tr-notes').value);
        fbId = 'tr-feedback';
      } else {
        fd.append('formula', document.getElementById('ins-formula').value);
        fd.append('estimated_price', this.calcInsurance());
        fd.append('vehicle_info', document.getElementById('ins-vehicle').value);
        fd.append('customer_name', document.getElementById('ins-name').value);
        fd.append('customer_phone', document.getElementById('ins-phone').value);
        const cg = document.getElementById('ins-cg');
        const cni = document.getElementById('ins-cni');
        if (cg && cg.files[0]) fd.append('carte_grise_file', cg.files[0]);
        if (cni && cni.files[0]) fd.append('cni_file', cni.files[0]);
        fbId = 'ins-feedback';
      }

      const resp = await fetch(ADS_CONFIG.restUrl + 'book', {
        method: 'POST',
        body: fd
      });
      const data = await resp.json();
      const fb = document.getElementById(fbId);
      if (resp.ok) {
        fb.innerHTML = '<div class="ads-alert ads-alert-success">Demande enregistrée (Réf : <strong>' + data.reference + '</strong>). Un conseiller vous appelle sous 10 min.</div>';
      } else {
        fb.innerHTML = '<div class="ads-alert ads-alert-error">' + (data.message || 'Erreur') + '</div>';
      }
    },

    submitContact: async function () {
      const resp = await fetch(ADS_CONFIG.restUrl + 'book', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          type: 'transport',
          service_tier: document.getElementById('ct-subject').value,
          origin: 'Contact Web',
          destination: 'Agence ADS',
          estimated_price: 0,
          customer_name: document.getElementById('ct-name').value,
          customer_phone: document.getElementById('ct-phone').value,
          notes: document.getElementById('ct-msg').value
        })
      });
      const data = await resp.json();
      const fb = document.getElementById('ct-feedback');
      if (resp.ok) {
        fb.innerHTML = '<div class="ads-alert ads-alert-success">Message envoyé (Réf : ' + data.reference + '). Merci !</div>';
        document.getElementById('ads-contact-form').reset();
      } else {
        fb.innerHTML = '<div class="ads-alert ads-alert-error">' + (data.message || 'Erreur') + '</div>';
      }
    }
  };

  document.addEventListener('DOMContentLoaded', function () {
    updateCartBadge();
    if (document.getElementById('ads-cart-items-list')) {
      ADSApp.renderCheckoutCart();
    }
    if (document.getElementById('ins-price-display')) {
      ADSApp.calcInsurance();
    }
    ['ads-m-start', 'ads-m-end', 'ads-m-start-time', 'ads-m-end-time', 'ads-m-pickup', 'ads-m-return', 'ads-m-insurance', 'ads-m-gps', 'ads-m-baby'].forEach(function (id) {
      const el = document.getElementById(id);
      if (el) el.addEventListener('change', function () { ADSApp.refreshRentalQuote(); });
    });
  });
})();

/* Chic Scroll Reveal Choreography & Header Elevation */
(function () {
  function initReveal() {
    const els = document.querySelectorAll('[data-reveal]');
    if (!els.length) return;
    if (!('IntersectionObserver' in window)) {
      els.forEach(function (el) { el.classList.add('is-visible'); });
      return;
    }
    const io = new IntersectionObserver(function (entries) {
      let delay = 0;
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.style.transitionDelay = (delay * 75) + 'ms';
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
          delay = (delay + 1) % 4;
        }
      });
    }, { threshold: 0.1 });

    els.forEach(function (el) { io.observe(el); });
  }

  function initHeaderScroll() {
    const hdr = document.getElementById('ads-site-header');
    if (!hdr) return;
    window.addEventListener('scroll', function () {
      if (window.scrollY > 24) hdr.classList.add('scrolled');
      else hdr.classList.remove('scrolled');
    }, { passive: true });
  }

  document.addEventListener('DOMContentLoaded', function () {
    initReveal();
    initHeaderScroll();
  });
})();
