<style>
:root{
    --bg:#050806; --surface:#0d130f; --surface2:#131c16; --border:#1e2b22;
    --text:#e8f1ea; --soft:#b3c4b8; --muted:#7f9686;
    --accent:#22c55e; --accent2:#16a34a; --ink:#04130a;
}
html{color-scheme:dark}
body{font-family:'Inter',ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,Arial,sans-serif;background:var(--bg);color:var(--text)}
.app-bg{background:radial-gradient(60% 38% at 50% -8%,rgba(34,197,94,.15),transparent 70%),var(--bg)}
.app-header{background:var(--surface);border-bottom:1px solid var(--border)}
.app-footer{padding:28px 16px;text-align:center;font-size:12px;color:var(--muted)}
::placeholder{color:#5d7364!important}

/* ---- map Breeze/Tailwind light+dark classes to the green/black palette ---- */
.bg-white,.dark\:bg-gray-800{background-color:var(--surface)!important}
.bg-gray-50,.dark\:bg-gray-700{background-color:var(--surface2)!important}
.bg-gray-100,.dark\:bg-gray-900{background-color:var(--bg)!important}
.bg-gray-200{background-color:var(--surface2)!important}
.hover\:bg-gray-100:hover,.hover\:bg-gray-50:hover,.hover\:bg-gray-300:hover,.dark\:hover\:bg-gray-800:hover,.dark\:hover\:bg-gray-900:hover,.focus\:bg-gray-100:focus,.dark\:focus\:bg-gray-800:focus{background-color:#1a261e!important}
.text-gray-900,.text-gray-800,.dark\:text-gray-100,.dark\:text-gray-200{color:var(--text)!important}
.text-gray-700,.text-gray-600,.dark\:text-gray-300,.dark\:text-gray-400{color:var(--soft)!important}
.text-gray-500,.text-gray-400{color:var(--muted)!important}
.hover\:text-gray-900:hover,.hover\:text-gray-700:hover,.dark\:hover\:text-gray-100:hover,.dark\:hover\:text-gray-300:hover,.hover\:text-gray-500:hover{color:var(--accent)!important}
.border-gray-100,.border-gray-200,.border-gray-300,.dark\:border-gray-700,.dark\:border-gray-600,.divide-gray-200>*{border-color:var(--border)!important}
.shadow,.shadow-sm,.shadow-md{box-shadow:0 10px 30px rgba(0,0,0,.35)!important}
.sm\:rounded-lg{border:1px solid var(--border);border-radius:14px!important}

/* accent (indigo -> green) */
.text-indigo-600,.text-indigo-400,.dark\:text-indigo-400{color:#4ade80!important}
.bg-indigo-600{background-color:var(--accent)!important;color:var(--ink)!important;font-weight:600}
.hover\:bg-indigo-500:hover{background-color:#4ade80!important}
.border-indigo-400,.dark\:border-indigo-600,.border-indigo-500{border-color:var(--accent)!important}
input:focus,select:focus,textarea:focus{--tw-ring-color:var(--accent)!important;border-color:var(--accent)!important;outline:none}
input,select,textarea{border-radius:10px!important}
input[type=checkbox]{border-radius:5px!important}
input[type=checkbox]:checked{background-color:var(--accent)!important;border-color:var(--accent)!important}

/* Breeze buttons all carry .tracking-widest */
.tracking-widest{background-color:var(--accent)!important;color:var(--ink)!important;border-color:transparent!important;border-radius:9999px!important;font-weight:700}
.tracking-widest:hover{background-color:#4ade80!important}
.tracking-widest.bg-red-600{background-color:#dc2626!important;color:#fff!important}
.tracking-widest.bg-red-600:hover{background-color:#ef4444!important}
.tracking-widest.bg-white{background-color:transparent!important;color:var(--text)!important;border:1px solid var(--border)!important}
.tracking-widest.bg-white:hover{background-color:#1a261e!important}

/* status colours */
.bg-green-100{background-color:rgba(34,197,94,.12)!important;border:1px solid rgba(34,197,94,.35)}
.text-green-800,.text-green-600{color:#86efac!important}
.text-red-600,.text-red-500{color:#f87171!important}
.text-yellow-600{color:#fbbf24!important}

/* tables */
table thead{background-color:var(--surface2)!important;color:var(--muted)!important;letter-spacing:.06em}
table tbody tr:hover{background:rgba(34,197,94,.05)}

/* badges */
.badge{display:inline-block;padding:2px 10px;border-radius:9999px;font-size:12px;font-weight:600;white-space:nowrap}
.badge-available{background:rgba(34,197,94,.15);color:#4ade80}
.badge-in_use{background:rgba(59,130,246,.15);color:#60a5fa}
.badge-borrowed{background:rgba(245,158,11,.15);color:#fbbf24}
.badge-damaged{background:rgba(239,68,68,.15);color:#f87171}
.badge-out_of_stock{background:rgba(148,163,184,.15);color:#cbd5e1}
</style>
