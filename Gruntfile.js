module.exports = function(grunt) {
	var path = require('path'),
		gc = {
			default: [
				"clean:all",
				"concat",
				"uglify",
				"less",
				"autoprefixer",
				"group_css_media_queries",
				"cssmin",
				"compress"
			]
		};

	require('load-grunt-tasks')(grunt);

	grunt.initConfig({
		globalConfig : gc,
		pkg : grunt.file.readJSON('package.json'),
		clean: {
			options: {
				force: true
			},
			all: [
				'ugore/js/',
				'ugore/css/',
				'test/'
			]
		},
		concat: {
			options: {
				separator: "\n",
			},
			appjs: {
				src: [
					"bower_components/fancybox/src/js/core.js",
					// обработка ссылок на видео
					// YouTube, RUTUBE, Viemo
					'src/media.js',
					"bower_components/fancybox/src/js/guestures.js",
					"bower_components/fancybox/src/js/slideshow.js",
					"bower_components/fancybox/src/js/fullscreen.js",
					"bower_components/fancybox/src/js/thumbs.js",
					"bower_components/fancybox/src/js/hash.js",
					"bower_components/fancybox/src/js/wheel.js",
				],
				dest: 'ugore/js/jquery.fancybox.js'
			},
			main: {
				src: [
					'src/main.js'
				],
				dest: 'ugore/js/main.js'
			},
			css: {
				src: [
					'bower_components/fancybox/src/css/*.css'
				],
				dest: 'test/css/jquery.fancybox.css'
			}
		},
		uglify: {
			options: {
				sourceMap: false,
				compress: {
					drop_console: false
	  			},
	  			output: {
					ascii_only: true
				}
			},
			app: {
				files: [
					{
						expand: true,
						flatten : true,
						src: [
							'ugore/js/jquery.fancybox.js',
							'ugore/js/main.js'
						],
						dest: path.normalize(path.join(__dirname, 'ugore', 'js')),
						filter: 'isFile',
						rename: function (dst, src) {
							return path.normalize(path.join(dst, src.replace('.js', '.min.js')));
						}
					}
				]
			}
		},
		less: {
			css: {
				options : {
					compress: false,
					ieCompat: false,
				},
				files : {
					'test/css/main.css' : [
						'src/main.less'
					],
					'test/css/admin.css' : [
						'src/admin.less'
					],
					'test/css/noto-color-emoji.css' : [
						'src/noto-color-emoji.less'
					]
				}
			}
		},
		autoprefixer: {
			options: {
				browsers: [
					"last 5 version"
				],
				cascade: true
			},
			css: {
				files: {
					'test/css/main.css' : [
						'test/css/main.css'
					],
					'test/css/admin.css' : [
						'test/css/admin.css'
					],
					'test/css/jquery.fancybox.css' : [
						'test/css/jquery.fancybox.css'
					],
					'test/css/noto-color-emoji.css' : [
						'src/noto-color-emoji.less'
					]
				}
			}
		},
		group_css_media_queries: {
			group: {
				files: {
					'ugore/css//main.css': [
						'test/css/main.css'
					],
					'ugore/css//admin.css': [
						'test/css/admin.css'
					],
					'ugore/css//jquery.fancybox.css': [
						'test/css/jquery.fancybox.css'
					],
					'ugore/css/noto-color-emoji.css' : [
						'src/noto-color-emoji.less'
					]
				}
			}
		},
		cssmin: {
			options: {
				mergeIntoShorthands: false,
				roundingPrecision: -1
			},
			minify: {
				files: {
					'ugore/css/main.min.css' : ['ugore/css/main.css'],
					'ugore/css/admin.min.css' : ['ugore/css/admin.css'],
					'ugore/css/jquery.fancybox.min.css' : ['ugore/css/jquery.fancybox.css'],
					'ugore/css/noto-color-emoji.min.css' : ['ugore/css/noto-color-emoji.css']
				}
			}
		},
		lineending: {
			dist: {
				options: {
					eol: 'lf'
				},
				files: [
					{
						expand: true,
						cwd: 'ugore',
						src: ['**/*.{css,js,php,json,html}'],
						dest: 'ugore'
					}
				]
			}
		},
		compress: {
			main: {
				options: {
					archive: 'ugore.zip'
				},
				files: [
					{
						expand: true,
						cwd: '.',
						src: [
							'ugore/**'
						],
						dest: '/'
					},
				],
			},
		},
	});
	grunt.registerTask('default',	gc.default);
};