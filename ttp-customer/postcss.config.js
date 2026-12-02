const purgecss = require('@fullhuman/postcss-purgecss').default;

module.exports = {
  plugins: [
    require('autoprefixer'),
    ...(process.env.NODE_ENV === 'production'
      ? [
          purgecss({
            content: [
              './resources/views/**/*.blade.php',
              './resources/js/**/*.js',
              './resources/js/**/*.vue'
            ],
            defaultExtractor: content => content.match(/[\w-/:.]+(?<!:)/g) || [],
          }),
        ]
      : []),
  ],
}
