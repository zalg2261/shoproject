<template>
  <div class="page">
    <section class="hero">
      <div class="hero__copy">
        <p class="eyebrow">My K-Beauty Meadow</p>
        <h1>Soft-focus skin, syrupy lips, flushed gardens.</h1>
        <p>
          A playful log of Korean favorites curated for our school atelier. Every petal-toned compact,
          tint, and blush is sourced from brands we adore—ready to sparkle in IDR.
        </p>
        <div class="hero__metrics">
          <div class="metric" v-for="metric in inventorySummary" :key="metric.label">
            <p class="metric__value">{{ metric.count }}</p>
            <p class="metric__label">{{ metric.label }}</p>
          </div>
        </div>
      </div>
      <div class="hero__art">
        <div class="hero__orb hero__orb--blush"></div>
        <div class="hero__orb hero__orb--sage"></div>
        <div class="hero__orb hero__orb--ink"></div>
        <span class="hero__scribble">made in seoul daydreams</span>
      </div>
    </section>

    <section class="top-picks">
      <div class="section-heading">
        <div>
          <p class="eyebrow">Top 3 Picks · November</p>
          <h2>This month’s dreamy standouts</h2>
        </div>
        <p>
          We spotlight one cushion, one lip tint, and one blush to mirror the moodboard.
          Each card includes a short story plus price in rupiah so you can pitch it in class.
        </p>
      </div>

      <div class="top-grid">
        <article v-for="pick in topPicks" :key="pick.id" class="top-card">
          <div class="top-card__media">
            <img :src="pick.image" :alt="pick.title" loading="lazy" />
          </div>
          <div class="top-card__body">
            <p class="top-card__brand">{{ pick.brand }}</p>
            <h3>{{ pick.title }}</h3>
            <p class="top-card__desc">{{ pick.description }}</p>
            <div class="top-card__meta">
              <span class="pill">{{ pick.category }}</span>
              <span>{{ formatCurrency(pick.price) }}</span>
            </div>
            <p class="top-card__cta">featured detail</p>
          </div>
        </article>
      </div>
    </section>

    <section class="catalog">
      <div class="section-heading">
        <div>
          <p class="eyebrow">Full Library</p>
          <h2>Makeup inventory tracker</h2>
        </div>
        <p>
          Use the filters, sorting, and pagination to browse all 150 items—from velvety cushions to watercolor blushes.
          Row numbers flow across pages so your inventory notes stay precise.
        </p>
      </div>

      <div class="controls">
        <label class="field">
          <span>Search name / category</span>
          <input v-model="keyword" type="search" placeholder="e.g. Dew Tint / Cushion" />
        </label>

        <label class="field">
          <span>Sort by</span>
          <select v-model="sort_by">
            <option value="">Default</option>
            <option value="nama_produk">Product Name</option>
            <option value="harga">Price</option>
            <option value="stok">Stock</option>
          </select>
        </label>

        <label class="field">
          <span>Direction</span>
          <select v-model="sort_dir">
            <option value="asc">Ascending</option>
            <option value="desc">Descending</option>
          </select>
        </label>

        <label class="field">
          <span>Items per page</span>
          <select v-model.number="limit">
            <option v-for="option in perPageOptions" :key="option" :value="option">
              {{ option }}
            </option>
          </select>
        </label>
      </div>

      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>No</th>
              <th>Product Name</th>
              <th>Category</th>
              <th>Price (IDR)</th>
              <th>Stock</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(p, i) in produk" :key="p.id">
              <td>{{ start + i + 1 }}</td>
              <td>{{ p.nama_produk }}</td>
              <td><span class="pill pill--ghost">{{ p.kategori }}</span></td>
              <td>{{ formatCurrency(p.harga) }}</td>
              <td>{{ p.stok }}</td>
            </tr>
          </tbody>
        </table>
      </div>

      <p v-if="!loading && !errorMessage && produk.length === 0" class="status">
        No products match your current filters.
      </p>
      <p v-if="errorMessage" class="status error">{{ errorMessage }}</p>
      <p v-if="loading" class="status">One moment—we are fetching the freshest listings.</p>

      <div class="pagination">
        <button @click="prevPage" :disabled="page === 1 || loading">← Previous</button>
        <span>Page {{ page }} of {{ totalPages }}</span>
        <button @click="nextPage" :disabled="(page * limit) >= count || loading">Next →</button>
      </div>
    </section>
  </div>
</template>

<script>
import axios from "axios";

export default {
  name: "ProdukView",

  data() {
    return {
      keyword: "",
      sort_by: "",
      sort_dir: "asc",
      produk: [],
      count: 0,
      page: 1,
      limit: 12,
      perPageOptions: [9, 12, 15],
      start: 0,
      loading: false,
      errorMessage: "",
      topPicks: [
        {
          id: "jsm-cushion",
          title: "Essential Skin Nuder Cushion Glow",
          brand: "Jung Saem Mool",
          description:
            "Cloud-skin finish with a hint of rosé. Perfect for presentations under harsh studio lights.",
          category: "Cushion",
          price: 690000,
          image: "/images/jungsaemmool.jpg",
        },
        {
          id: "amuse-lip",
          title: "Dew Tint #Vita Pumpkin",
          brand: "Amuse",
          description:
            "Juicy shine inspired by Seoul street cafés—vitamin-packed tint that keeps lips glazed for hours.",
          category: "Lip Tint",
          price: 320000,
          image: "/images/amuse.jpg",
        },
        {
          id: "hince-blush",
          title: "True Dimension Glow Cheek Gentle Blossom",
          brand: "Hince",
          description:
            "Soft-focus blush that melts like watercolor on cheeks—our go-to for dreamy, storybook looks.",
          category: "Blush",
          price: 420000,
          image: "/images/hince.jpg",
        },
      ],
      inventorySummary: [
        { label: "Cushion cloudskin", count: "50 items" },
        { label: "Lip tint syrup", count: "50 items" },
        { label: "Blush petal wash", count: "50 items" },
      ],
    };
  },

  computed: {
    totalPages() {
      return Math.max(1, Math.ceil(this.count / this.limit) || 1);
    },
  },

  watch: {
    keyword() {
      this.page = 1;
      this.fetchProduk();
    },
    sort_by() {
      this.page = 1;
      this.fetchProduk();
    },
    sort_dir() {
      this.page = 1;
      this.fetchProduk();
    },
    limit() {
      this.page = 1;
      this.fetchProduk();
    },
  },

  methods: {
    formatCurrency(value) {
      if (typeof value !== "number") return value;
      return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        maximumFractionDigits: 0,
      }).format(value);
    },

    async fetchProduk() {
      this.loading = true;
      this.errorMessage = "";
      this.start = (this.page - 1) * this.limit;

      try {
        const { data } = await axios.post("/api/produk/list", {
          keyword: this.keyword,
          sort_by: this.sort_by,
          sort_dir: this.sort_dir,
          start: this.start,
          limit: this.limit,
        });

        this.count = data.count;
        this.produk = data.produk;
      } catch (error) {
        this.errorMessage =
          error.response?.data?.message || "Failed to load product data.";
        this.count = 0;
        this.produk = [];
      } finally {
        this.loading = false;
      }
    },

    nextPage() {
      if (this.page * this.limit < this.count) {
        this.page++;
        this.fetchProduk();
      }
    },

    prevPage() {
      if (this.page > 1) {
        this.page--;
        this.fetchProduk();
      }
    },
  },

  mounted() {
    this.fetchProduk();
  },
};
</script>

<style scoped>
.page {
  display: flex;
  flex-direction: column;
  gap: 4rem;
}

.hero {
  padding: 3rem;
  border-radius: 32px;
  background: linear-gradient(135deg, rgba(243, 238, 215, 0.95), rgba(223, 214, 164, 0.65));
  box-shadow: 0 30px 70px rgba(50, 31, 18, 0.08);
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 2rem;
  position: relative;
  overflow: hidden;
}

.hero__copy h1 {
  font-size: clamp(2rem, 4vw, 3rem);
  line-height: 1.2;
  margin-bottom: 0.75rem;
}

.hero__copy p {
  color: var(--text-muted);
  max-width: 540px;
}

.hero__metrics {
  display: flex;
  margin-top: 2rem;
  gap: 1.25rem;
  flex-wrap: wrap;
}

.metric {
  background: rgba(255, 255, 255, 0.7);
  border-radius: 18px;
  padding: 0.75rem 1.25rem;
  border: 1px solid var(--border-soft);
}

.metric__value {
  font-family: 'Playfair Display', serif;
  font-size: 1.5rem;
}

.metric__label {
  text-transform: uppercase;
  letter-spacing: 1px;
  font-size: 0.75rem;
  color: var(--text-muted);
}

.hero__art {
  position: relative;
  min-height: 240px;
}

.hero__orb {
  position: absolute;
  border-radius: 999px;
  filter: blur(0.3px);
  mix-blend-mode: multiply;
}

.hero__orb--blush {
  width: 200px;
  height: 200px;
  background: var(--petal);
  right: 10%;
  top: 0;
}

.hero__orb--sage {
  width: 140px;
  height: 140px;
  background: var(--moss);
  left: 0;
  bottom: 10%;
}

.hero__orb--ink {
  width: 100px;
  height: 100px;
  background: rgba(50, 31, 18, 0.75);
  right: 0;
  bottom: 0;
}

.hero__scribble {
  position: absolute;
  bottom: 1rem;
  left: 0;
  font-family: 'Playfair Display', serif;
  font-size: 0.9rem;
  color: var(--espresso);
  background: rgba(255, 255, 255, 0.6);
  padding: 0.4rem 0.8rem;
  border-radius: 999px;
}

.section-heading {
  display: flex;
  justify-content: space-between;
  gap: 1.5rem;
  flex-wrap: wrap;
}

.section-heading h2 {
  font-size: clamp(1.8rem, 3vw, 2.5rem);
}

.section-heading p {
  max-width: 520px;
  color: var(--text-muted);
}

.eyebrow {
  text-transform: uppercase;
  letter-spacing: 0.2em;
  font-size: 0.75rem;
  color: var(--moss);
  margin-bottom: 0.6rem;
}

.top-grid {
  margin-top: 1.5rem;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 1.5rem;
}

.top-card {
  border-radius: 24px;
  overflow: hidden;
  background: #fffdf8;
  border: 1px solid rgba(50, 31, 18, 0.08);
  box-shadow: 0 25px 60px rgba(50, 31, 18, 0.07);
  display: flex;
  flex-direction: column;
}

.top-card__media img {
  width: 100%;
  height: 220px;
  object-fit: cover;
}

.top-card__body {
  padding: 1.5rem;
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.top-card__brand {
  text-transform: uppercase;
  letter-spacing: 0.1em;
  font-size: 0.75rem;
  color: var(--moss);
}

.top-card__desc {
  color: var(--text-muted);
}

.top-card__meta {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.top-card__cta {
  margin-top: 0.25rem;
  text-transform: uppercase;
  font-size: 0.75rem;
  letter-spacing: 0.2em;
  color: var(--text-muted);
}

.catalog {
  background: rgba(255, 255, 255, 0.9);
  border-radius: 28px;
  padding: 2.5rem;
  border: 1px solid rgba(50, 31, 18, 0.08);
  box-shadow: 0 20px 50px rgba(50, 31, 18, 0.06);
}

.controls {
  margin-top: 1.5rem;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
}

.field {
  display: flex;
  flex-direction: column;
  gap: 0.4rem;
  font-size: 0.85rem;
  color: var(--text-muted);
}

.field input,
.field select {
  border-radius: 14px;
  border: 1px solid var(--border-soft);
  padding: 0.65rem 0.9rem;
  font-size: 0.95rem;
  background: #fff;
}

.table-wrapper {
  margin-top: 2rem;
  border-radius: 20px;
  overflow: hidden;
  border: 1px solid rgba(50, 31, 18, 0.08);
}

table {
  width: 100%;
  border-collapse: collapse;
  background: #fffefa;
}

th {
  text-align: left;
  padding: 1rem;
  font-size: 0.85rem;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: var(--moss);
  background: rgba(243, 238, 215, 0.6);
}

td {
  padding: 1rem;
  border-top: 1px solid rgba(50, 31, 18, 0.07);
}

.pill {
  display: inline-flex;
  align-items: center;
  gap: 0.3rem;
  padding: 0.2rem 0.75rem;
  border-radius: 999px;
  font-size: 0.8rem;
  background: var(--rosewood);
  color: #fff;
}

.pill--ghost {
  background: rgba(161, 93, 102, 0.15);
  color: var(--rosewood);
}

.status {
  margin-top: 1rem;
  font-style: italic;
  color: var(--text-muted);
}

.status.error {
  color: var(--rosewood);
}

.pagination {
  margin-top: 1.5rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 1rem;
}

.pagination button {
  border: none;
  border-radius: 999px;
  padding: 0.65rem 1.5rem;
  font-weight: 600;
  background: var(--petal);
  color: var(--espresso);
  cursor: pointer;
}

.pagination button[disabled] {
  opacity: 0.4;
  cursor: not-allowed;
}

@media (max-width: 640px) {
  .hero,
  .catalog {
    padding: 1.75rem;
  }

  th,
  td {
    padding: 0.75rem;
  }
}
</style>
