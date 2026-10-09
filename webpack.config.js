const path = require('path');
const MiniCssExtractPlugin = require('mini-css-extract-plugin');
const CssMinimizerPlugin = require('css-minimizer-webpack-plugin');
const TerserPlugin = require('terser-webpack-plugin');
const CopyPlugin = require('copy-webpack-plugin');
const ImageMinimizerPlugin = require('image-minimizer-webpack-plugin');
const fs = require('fs');

// Treat `--mode production` (what `npm run build` passes) as production too,
// not only an explicit NODE_ENV=production.
const isProduction =
  process.env.NODE_ENV === 'production' || process.argv.includes('production');

/**
 * Recursively collect all files matching an extension under a directory.
 * Used to add PHP template files as webpack watch dependencies so Tailwind
 * JIT regenerates CSS whenever a template class changes.
 */
function collectFiles(dir, ext, results = []) {
  if (!fs.existsSync(dir)) return results;
  for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
    const fullPath = path.join(dir, entry.name);
    if (entry.isDirectory() && entry.name !== 'node_modules' && entry.name !== 'vendor') {
      collectFiles(fullPath, ext, results);
    } else if (entry.isFile() && entry.name.endsWith(ext)) {
      results.push(fullPath);
    }
  }
  return results;
}

/** Webpack plugin: adds all PHP template files to the watch graph. */
class WatchTemplatesPlugin {
  apply(compiler) {
    compiler.hooks.afterCompile.tap('WatchTemplatesPlugin', (compilation) => {
      collectFiles(compiler.context, '.php').forEach((file) => {
        compilation.fileDependencies.add(file);
      });
    });
  }
}

module.exports = {
  mode: isProduction ? 'production' : 'development',

  entry: {
    app: './src/js/app.js',
    'tinymce-shortcodes': './src/js/tinymce-shortcodes.js',
  },

  output: {
    path: path.resolve(__dirname, 'public'),
    filename: 'js/[name].js',
    clean: false,
  },

  module: {
    rules: [
      // JavaScript — transpile with Babel
      {
        test: /\.js$/,
        exclude: /node_modules/,
        use: {
          loader: 'babel-loader',
          options: {
            presets: [['@babel/preset-env', { targets: '> 0.25%, not dead' }]],
          },
        },
      },

      // SCSS / CSS — Tailwind via PostCSS, then extract to file
      {
        test: /\.(scss|css)$/,
        use: [
          MiniCssExtractPlugin.loader,
          'css-loader',
          'postcss-loader',
          'sass-loader',
        ],
      },

      // Images imported directly from JS/SCSS
      {
        test: /\.(jpe?g|png|gif|svg|webp|avif)$/i,
        type: 'asset/resource',
        generator: { filename: 'images/[name][ext]' },
      },
    ],
  },

  plugins: [
    // Extract CSS to public/css/app.css
    new MiniCssExtractPlugin({
      filename: 'css/[name].css',
    }),

    // Copy src/images → public/images (optimised by ImageMinimizerPlugin below)
    new CopyPlugin({
      patterns: [
        {
          from: 'src/images',
          to: 'images',
          noErrorOnMissing: true,
        },
      ],
    }),

    // Re-build when any PHP template changes (Tailwind JIT)
    new WatchTemplatesPlugin(),
  ],

  optimization: {
    minimizer: [
      // Minify JS
      new TerserPlugin({
        terserOptions: {
          compress: { drop_console: isProduction },
          format: { comments: false },
        },
        extractComments: false,
      }),

      // Minify CSS
      new CssMinimizerPlugin(),

      // Optimise images (both imported and copied via CopyPlugin)
      new ImageMinimizerPlugin({
        minimizer: {
          implementation: ImageMinimizerPlugin.sharpMinify,
          options: {
            encodeOptions: {
              jpeg: { quality: 85 },
              png: { quality: 85 },
              webp: { quality: 85 },
              avif: { quality: 80 },
              gif: {},
            },
          },
        },
      }),
    ],
  },

  devtool: isProduction ? false : 'source-map',

  watchOptions: {
    ignored: /node_modules/,
  },

  stats: {
    colors: true,
    modules: false,
    children: false,
  },
};
