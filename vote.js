const form = document.getElementById('voteForm');
const message = document.getElementById('message');

form.addEventListener('submit', async (e) => {
  e.preventDefault();

  const nom = document.getElementById('nom').value.trim();
  const matricule = document.getElementById('matricule').value.trim();
  const candidat = document.querySelector('input[name="candidat"]:checked');

  // 1. Vérification côté client
  if (!nom || !matricule || !candidat) {
    message.textContent = "⚠️ Remplis tout et choisis un candidat.";
    message.className = "error";
    return;
  }

  if (matricule.length < 5) {
    message.textContent = "⚠️ Matricule invalide.";
    message.className = "error";
    return;
  }

  // 2. Anti double-vote local
  if (localStorage.getItem('a_vote_' + matricule)) {
    message.textContent = "❌ Tu as déjà voté avec ce matricule.";
    message.className = "error";
    return;
  }

  // 3. Envoi au PHP
  const formData = new FormData();
  formData.append('nom', nom);
  formData.append('matricule', matricule);
  formData.append('candidat', candidat.value);

  try {
    const res = await fetch('php/vote.php', { method: 'POST', body: formData });
    const data = await res.json();

    if (data.success) {
      localStorage.setItem('a_vote_' + matricule, '1');
      message.textContent = "✅ Merci " + nom + ", ton vote pour " + candidat.value + " est enregistré !";
      message.className = "success";
      form.reset();
      chargerResultats();
    } else {
      message.textContent = "❌ " + data.message;
      message.className = "error";
    }
  } catch (err) {
    message.textContent = "❌ Erreur serveur, réessaie.";
    message.className = "error";
  }
});

// Résultats
async function chargerResultats() {
  const res = await fetch('php/resultats.php');
  const data = await res.json();
  const div = document.getElementById('resultats');
  div.innerHTML = "";
  let total = 0;
  data.forEach(r => total += parseInt(r.total));
  if (total === 0) total = 1;

  data.forEach(r => {
    const pct = Math.round((r.total / total) * 100);
    div.innerHTML += `
      <p><strong>${r.candidat}</strong> - ${r.total} voix (${pct}%)</p>
      <div class="barre"><div class="barre-fill" style="width:${pct}%">${pct}%</div></div>
    `;
  });
}

document.getElementById('btnResultats').addEventListener('click', chargerResultats);