import { spawnSync } from 'node:child_process';
import process from 'node:process';

const commandMap = {
  dev: 'server:watch',
  build: 'list',
  start: 'start',
};

const mode = process.argv[2];
const hyperfCmd = commandMap[mode];

if (!hyperfCmd) {
  console.error('Usage: node scripts/run-hyperf.mjs <dev|build|start>');
  process.exit(1);
}

const port = process.env.PORT || '3000';

const hasNativeRuntime =
  spawnSync(
    'php',
    [
      '-r',
      "exit((extension_loaded('pcntl') && (extension_loaded('swoole') || extension_loaded('swow'))) ? 0 : 1);",
    ],
    { stdio: 'ignore' },
  ).status === 0;

if (hasNativeRuntime) {
  const res = spawnSync('php', ['bin/hyperf.php', hyperfCmd], {
    stdio: 'inherit',
    env: { ...process.env, PORT: port },
  });
  process.exit(res.status ?? 1);
}

const dockerReady = spawnSync('docker', ['info'], { stdio: 'ignore' }).status === 0;
if (!dockerReady) {
  console.error(
    [
      'Local PHP lacks ext-pcntl and ext-swoole/ext-swow, and Docker daemon is not running.',
      'Start Docker Desktop (or run inside WSL2 with PHP 8.3+ + ext-swoole + ext-pcntl), then re-run `npm run dev`.',
    ].join('\n'),
  );
  process.exit(1);
}

const dockerArgs = [
  'run',
  '--rm',
  ...(process.stdin.isTTY ? ['-it'] : []),
  ...(mode === 'build' ? [] : ['-p', `${port}:${port}`]),
  '-e',
  `PORT=${port}`,
  '-v',
  `${process.cwd()}:/app`,
  '-w',
  '/app',
  'hyperf/hyperf:8.3-alpine-v3.19-swoole',
  'php',
  'bin/hyperf.php',
  hyperfCmd,
];

const res = spawnSync('docker', dockerArgs, { stdio: 'inherit' });
process.exit(res.status ?? 1);
