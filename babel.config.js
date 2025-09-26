module.exports = {
  presets: [
    [
      '@babel/preset-env',
      {
        targets: { browsers: ['> 0.25%', 'not dead'] },
        useBuiltIns: false,
      },
    ],
  ],
  // Use maintained transform plugins (proposal plugins deprecated once features are in spec)
  plugins: [
    '@babel/plugin-transform-optional-chaining',
    '@babel/plugin-transform-nullish-coalescing-operator',
  ],
};
