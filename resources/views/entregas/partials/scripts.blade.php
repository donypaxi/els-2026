<script>
  // =============================
  // SIDEBAR TOGGLE
  // =============================
  const toggleBtn = document.getElementById("menu-toggle");
  const sidebar = document.getElementById("sidebar");

  toggleBtn?.addEventListener("click", function () {
    sidebar?.classList.toggle("collapsed");
  });
</script>

<script>
  // =============================
  // MODAL ENTREGAS
  // =============================

  let lastTriggerBtn = null;

  const modalEntregas = document.getElementById("modalEntregas");
  const itemsContainer = document.getElementById("entregaItemsContainer");
  const entregasExistentesContainer = document.getElementById("entregasExistentesContainer");
  const btnAddItem = document.getElementById("btnAddEntregaItem");
  const formEntregas = document.getElementById("formEntregas");
  const inputPersonalId = document.getElementById("entregasPersonalId");
  const labelPersonal = document.getElementById("entregasPersonalLabel");

  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content");

  const ARTICULOS = (window.ARTICULOS || []).map(a => ({
    id: a.id,
    nombre: a.nombre
  }));

  if (!modalEntregas || !itemsContainer || !formEntregas) {
    console.warn("Modal o formulario de entregas no encontrado.");
  } else {

    // -----------------------------
    // Helpers
    // -----------------------------
    function optionsArticulos() {
      if (!ARTICULOS.length) {
        return `<option value="" disabled selected>No hay artículos</option>`;
      }

      return `
        <option value="" disabled selected>Seleccione...</option>
        ${ARTICULOS.map(a => `<option value="${a.id}">${a.nombre}</option>`).join("")}
      `;
    }

    function limpiarNuevasEntregas() {
      itemsContainer.innerHTML = "";
    }

    function mostrarToastSimple(msg) {
      alert(msg);
    }

    // -----------------------------
    // Render entregas existentes
    // -----------------------------
    function renderEntregasExistentes(entregas) {
      entregasExistentesContainer.innerHTML = "";

      if (!entregas.length) {
        entregasExistentesContainer.innerHTML = `
          <div class="text-muted small">
            No hay entregas registradas.
          </div>
        `;
        return;
      }

      entregas.forEach(entrega => {
        const card = document.createElement("div");
        card.className = "card border-0 shadow-sm rounded-4 mb-3";

        card.innerHTML = `
          <div class="card-body p-3">
            <div class="row align-items-center">
              <div class="col-md-4">
                <strong>${entrega.articulo?.nombre || "Sin artículo"}</strong>
              </div>

              <div class="col-md-2">
                Cantidad: ${entrega.cantidad}
              </div>

              <div class="col-md-3">
                Fecha: ${entrega.fecha_entrega}
              </div>

              <div class="col-md-3 text-end">
                <button type="button" class="btn btn-sm btn-outline-danger btn-delete-existente">
                  Eliminar
                </button>
              </div>
            </div>
          </div>
        `;

        const btnDelete = card.querySelector(".btn-delete-existente");

        btnDelete?.addEventListener("click", async () => {
          try {
            if (!confirm("¿Eliminar esta entrega?")) return;

            const response = await fetch(`/entregas/${entrega.id}`, {
              method: "DELETE",
              headers: {
                "X-CSRF-TOKEN": csrfToken,
                "Accept": "application/json",
                "X-Requested-With": "XMLHttpRequest"
              }
            });

            if (!response.ok) {
              const errorText = await response.text();
              console.error("Error DELETE:", response.status, errorText);
              throw new Error(`No se pudo eliminar. Código: ${response.status}`);
            }

            card.remove();

            if (!entregasExistentesContainer.children.length) {
              entregasExistentesContainer.innerHTML = `
                <div class="text-muted small">
                  No hay entregas registradas.
                </div>
              `;
            }

          } catch (error) {
            console.error("Error eliminando entrega existente:", error);
            alert("No se pudo eliminar.");
          }
        });

        entregasExistentesContainer.appendChild(card);
      });
    }

    // -----------------------------
    // Build nuevos ítems
    // -----------------------------
    function buildItem(idx, data = {}) {
      const today = new Date().toISOString().slice(0, 10);

      const wrapper = document.createElement("div");
      wrapper.className = "card border-0 shadow-sm rounded-4 mb-3";

      wrapper.innerHTML = `
        <div class="card-body p-3">
          <div class="row g-3 align-items-end">

            <div class="col-md-4">
              <label class="form-label fw-semibold">Tipo de EPP</label>
              <select name="items[${idx}][articulo_id]" class="form-select rounded-3" required>
                ${optionsArticulos()}
              </select>
            </div>

            <div class="col-md-2">
              <label class="form-label fw-semibold">Cantidad</label>
              <input type="number"
                     min="1"
                     value="${data.cantidad || 1}"
                     name="items[${idx}][cantidad]"
                     class="form-control rounded-3 text-center"
                     required>
            </div>

            <div class="col-md-3">
              <label class="form-label fw-semibold">Fecha de entrega</label>
              <input type="date"
                     value="${data.fecha_entrega || today}"
                     name="items[${idx}][fecha_entrega]"
                     class="form-control rounded-3"
                     required>
            </div>

            <div class="col-md-3">
              <button type="button"
                      class="btn btn-sm btn-outline-danger rounded-pill px-3 btn-remove w-100">
                Eliminar
              </button>
            </div>
          </div>
        </div>
      `;

      const articuloSelect = wrapper.querySelector('select[name*="[articulo_id]"]');
      if (articuloSelect && data.articulo_id) {
        articuloSelect.value = data.articulo_id;
      }

      wrapper.querySelector(".btn-remove")?.addEventListener("click", () => {
        wrapper.remove();
        reindexItems();

        if (itemsContainer.children.length === 0) {
          addNewItem();
        }
      });

      return wrapper;
    }

    function reindexItems() {
      const cards = Array.from(itemsContainer.children);

      const values = cards.map(card => ({
        articulo_id: card.querySelector('select[name*="[articulo_id]"]')?.value || "",
        cantidad: card.querySelector('input[name*="[cantidad]"]')?.value || "1",
        fecha_entrega: card.querySelector('input[name*="[fecha_entrega]"]')?.value || "",
      }));

      itemsContainer.innerHTML = "";

      values.forEach((v, i) => {
        const newCard = buildItem(i, v);
        itemsContainer.appendChild(newCard);
      });
    }

    function addNewItem(data = {}) {
      const idx = itemsContainer.children.length;
      itemsContainer.appendChild(buildItem(idx, data));
    }

    // -----------------------------
    // Cargar entregas existentes
    // -----------------------------
    async function cargarEntregas(personalId) {
      try {
        const response = await fetch(`/personal/${personalId}/entregas`, {
          headers: {
            "Accept": "application/json",
            "X-Requested-With": "XMLHttpRequest"
          }
        });

        if (!response.ok) {
          const errorText = await response.text();
          console.error("Error GET entregas:", response.status, errorText);
          throw new Error(`Error cargando entregas: ${response.status}`);
        }

        const entregas = await response.json();

        renderEntregasExistentes(entregas);
        limpiarNuevasEntregas();
        addNewItem();

      } catch (error) {
        console.error("Error al cargar entregas:", error);
        renderEntregasExistentes([]);
        limpiarNuevasEntregas();
        addNewItem();
      }
    }

    // -----------------------------
    // Abrir/cerrar modal
    // -----------------------------
    modalEntregas.addEventListener("show.bs.modal", async (event) => {
      const btn = event.relatedTarget;
      lastTriggerBtn = btn || null;

      const personalId = btn?.getAttribute("data-personal-id") || "";
      const personalNombre = btn?.getAttribute("data-personal-nombre") || "-";

      if (inputPersonalId) inputPersonalId.value = personalId;
      if (labelPersonal) labelPersonal.textContent = personalNombre;

      await cargarEntregas(personalId);
    });

    modalEntregas.addEventListener("hidden.bs.modal", () => {
      lastTriggerBtn?.focus?.();
    });

    // -----------------------------
    // Agregar otro artículo
    // -----------------------------
    btnAddItem?.addEventListener("click", () => addNewItem());

    // -----------------------------
    // Guardar nuevas entregas sin recargar
    // -----------------------------
    formEntregas.addEventListener("submit", async function (e) {
      e.preventDefault();

      if (itemsContainer.children.length === 0) {
        alert("Agrega al menos un ítem.");
        return;
      }

      const formData = new FormData(this);

      try {
        const response = await fetch(this.action, {
          method: "POST",
          headers: {
            "X-CSRF-TOKEN": csrfToken,
            "Accept": "application/json",
            "X-Requested-With": "XMLHttpRequest"
          },
          body: formData
        });

        const result = await response.json();

        if (!response.ok) {
          console.error("Error guardando:", result);
          throw new Error(result.message || "Error al guardar entregas");
        }

        mostrarToastSimple(result.message || "Entregas guardadas correctamente");

        const personalId = formData.get("personal_id");
        await cargarEntregas(personalId);

      } catch (error) {
        console.error("Error al guardar entregas:", error);
        alert("Error al guardar entregas");
      }
    });
  }

  // =============================
  // MENSAJE FLASH
  // =============================
  setTimeout(() => {
    const alert = document.getElementById("alertSuccess");
    if (alert) {
      alert.style.transition = "opacity 0.5s";
      alert.style.opacity = "0";
      setTimeout(() => alert.remove(), 500);
    }
  }, 5000);
</script>