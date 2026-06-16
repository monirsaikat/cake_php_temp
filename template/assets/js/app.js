/* Nexus Admin — shared scripts */
(function () {
  "use strict";

  /* ---- Mobile sidebar ---- */
  const sidebar  = document.getElementById("sidebar");
  const backdrop = document.getElementById("sidebarBackdrop");
  const toggle   = document.getElementById("menuToggle");

  function openSidebar()  { sidebar?.classList.add("show"); backdrop?.classList.add("show"); }
  function closeSidebar() { sidebar?.classList.remove("show"); backdrop?.classList.remove("show"); }

  toggle?.addEventListener("click", openSidebar);
  backdrop?.addEventListener("click", closeSidebar);
  document.addEventListener("keydown", (e) => { if (e.key === "Escape") closeSidebar(); });

  /* ---- Charts (dashboard only) ---- */
  if (typeof Chart === "undefined") return;

  const css = getComputedStyle(document.documentElement);
  const brand = css.getPropertyValue("--brand").trim() || "#4f46e5";
  const grid  = "rgba(231,233,238,.9)";
  const tick  = css.getPropertyValue("--muted").trim() || "#767d8c";
  Chart.defaults.font.family = css.getPropertyValue("--font-body").trim() || "Inter";
  Chart.defaults.font.size = 12;
  Chart.defaults.color = tick;

  /* Revenue area chart */
  const revEl = document.getElementById("revenueChart");
  if (revEl) {
    const ctx = revEl.getContext("2d");
    const grad = ctx.createLinearGradient(0, 0, 0, 260);
    grad.addColorStop(0, "rgba(79,70,229,.22)");
    grad.addColorStop(1, "rgba(79,70,229,0)");
    new Chart(ctx, {
      type: "line",
      data: {
        labels: ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],
        datasets: [{
          label: "Revenue",
          data: [28,33,30,42,39,48,52,49,61,58,67,72],
          borderColor: brand, borderWidth: 2.5,
          backgroundColor: grad, fill: true, tension: .4,
          pointRadius: 0, pointHoverRadius: 5, pointHoverBackgroundColor: brand,
          pointHoverBorderColor: "#fff", pointHoverBorderWidth: 2,
        }],
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false },
          tooltip: { backgroundColor: "#161922", padding: 10, cornerRadius: 8,
            callbacks: { label: (c) => " $" + c.parsed.y + "k" } } },
        scales: {
          x: { grid: { display: false }, border: { display: false } },
          y: { grid: { color: grid }, border: { display: false },
               ticks: { callback: (v) => "$" + v + "k" } },
        },
      },
    });
  }

  /* Traffic doughnut */
  const trafEl = document.getElementById("trafficChart");
  if (trafEl) {
    new Chart(trafEl, {
      type: "doughnut",
      data: {
        labels: ["Direct","Organic","Referral","Social"],
        datasets: [{
          data: [42, 28, 18, 12],
          backgroundColor: [brand, "#7c6cf0", "#a5b4fc", "#dadffb"],
          borderWidth: 0, hoverOffset: 6,
        }],
      },
      options: {
        responsive: true, maintainAspectRatio: false, cutout: "70%",
        plugins: { legend: { position: "bottom",
          labels: { usePointStyle: true, pointStyle: "circle", padding: 16, boxWidth: 8 } },
          tooltip: { backgroundColor: "#161922", padding: 10, cornerRadius: 8,
            callbacks: { label: (c) => " " + c.label + ": " + c.parsed + "%" } } },
      },
    });
  }
})();
