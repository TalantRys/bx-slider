import * as dartSass from 'sass';
import gulpSass from 'gulp-sass';
const sass = gulpSass(dartSass);

import { src, dest, watch, series } from 'gulp';
import gulpAutoPref from 'gulp-autoprefixer';
import sourcemaps from 'gulp-sourcemaps';
import rename from 'gulp-rename';
import gulpIf from 'gulp-if';
import changed, { compareContents } from "gulp-changed";
import debug from "gulp-debug";
import { deleteAsync } from 'del';

import webpack from 'webpack-stream';
import named from "vinyl-named";
import namedWithPath from "vinyl-named-with-path";
import MiniCssExtractPlugin from 'mini-css-extract-plugin';
import CssMinimizerPlugin from 'css-minimizer-webpack-plugin';
import TerserPlugin from 'terser-webpack-plugin';

import browserSync from 'browser-sync';
const server = browserSync.create();

const basePath = 'bitrix/templates/default/';
const isMinified = true;

const paths = {
    styles: {
        // Путь к основной папке с партиалами
        partials: ['node_modules'],
        // Путь к основной index.scss
        src: [
            basePath + 'src/css/**/*.scss'
        ],
        dist: basePath + 'dist/css'
    },
    componentStyles: {
        // Путь к основной папке с партиалами
        partials: [basePath + 'src/css/scss', 'node_modules'],
        // Путь к папке шаблона сайта
        src: [
            basePath + 'components/bitrix/**/*.scss'
        ]
    },
    scripts: {
        src: [
            basePath + '/src/js/**/*.js'
        ],
        dist: basePath + 'dist/js'
    }
}

const settings = {
    autoPref: [
        "last 15 versions",
        "not dead"
    ],
    debug: { title: 'Created: ' },
    changed: {
        options: {
            extension: '.css',
            hasChanged: compareContents,
        },
    }
}


export function clean() {
    return deleteAsync([basePath + 'dist/']);
}

export function serve(done) {
    server.init({
        proxy: 'https://app', // docker image with php
        open: false, // or true
        port: 5173,
        ui: {
            port: 5174,
        }
    });
    done();
}

// Универсальная функция для компиляции SCSS
function compileStyles(path, options = {}) {
    const { isMinified = false, loadPaths = [] } = options;

    return src(path)
        .pipe(changed((file) => file.base, settings.changed.options))
        .pipe(sourcemaps.init())
        .pipe(
            sass({
                loadPaths,
                style: isMinified ? 'compressed' : 'expanded',
            }).on('error', sass.logError)
        )
        .pipe(gulpAutoPref(settings.autoPref))
        .pipe(gulpIf(isMinified, rename({ suffix: '.min' })))
        .pipe(debug(settings.debug))
        .pipe(sourcemaps.write('.', { sourceRoot: './' }))
}

export function styles() {
    return compileStyles(paths.styles.src, {
        isMinified: isMinified,
        loadPaths: paths.styles.partials
    })
        .pipe(dest(paths.styles.dist))
        .pipe(server.stream());
};

export function componentStyles() {
    return compileStyles(paths.componentStyles.src, {
        isMinified: isMinified,
        loadPaths: paths.componentStyles.partials
    })
        .pipe(dest((file) => file.base))
        .pipe(server.stream());
};

export function scripts() {
    return src(paths.scripts.src)
        .pipe(named())
        // .pipe(namedWithPath())
        .pipe(webpack({
            mode: 'production',
            devtool: 'source-map',
            output: {
                library: 'Itb',
            },
            optimization: {
                minimize: isMinified,
                minimizer: [new CssMinimizerPlugin(), new TerserPlugin()],
                usedExports: true, // treeShake
            },
            plugins: [new MiniCssExtractPlugin()],
            module: {
                rules: [
                    {
                        test: /\.css$/i,
                        use: [MiniCssExtractPlugin.loader, /* "style-loader", */ "css-loader"],
                        // sideEffects: true,
                    }
                ]
            }
        }))
        .pipe(gulpIf(isMinified, rename({ suffix: '.min' })))
        // .pipe(rename(path => path.dirname = path.dirname.replace('src', 'dist')))
        .pipe(dest(paths.scripts.dist))
        .pipe(server.stream());
};

export function watcher() {
    watch(paths.styles.src, styles)

    watch(paths.componentStyles.src, componentStyles)

    watch(paths.scripts.src, scripts)
};


// Создаем задачу по умолчанию
export default series(clean, styles, componentStyles, scripts, serve, watcher);