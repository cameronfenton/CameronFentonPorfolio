module.exports = {
  // Tailwind v2 uses `purge` (v3 renamed it to `content`). With v3's key the
  // purge step is silently skipped and app.css ships every utility (~3 MB).
  purge: [
      './resources/views/**/*.blade.php',
      './resources/js/**/*.js',
  ],
  theme: {
      extend: {},
  },
  plugins: [],
};
