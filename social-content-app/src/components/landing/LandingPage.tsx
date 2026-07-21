import { Link } from 'react-router';
import {
  FaTiktok,
  FaYoutube,
  FaInstagram,
  FaFacebook,
  FaCalendarDays,
  FaWandMagicSparkles,
  FaRocket,
  FaShieldHalved,
  FaClapperboard,
  FaBell,
} from 'react-icons/fa6';
import { useCurrentUserQuery } from '../../services/authApi';

const platforms = [
  { icon: <FaYoutube aria-hidden />, name: 'YouTube', color: 'text-red-500' },
  { icon: <FaTiktok aria-hidden />, name: 'TikTok', color: 'text-gray-100' },
  { icon: <FaInstagram aria-hidden />, name: 'Instagram', color: 'text-pink-500' },
  { icon: <FaFacebook aria-hidden />, name: 'Facebook', color: 'text-blue-500' },
];

const features = [
  {
    icon: <FaRocket aria-hidden className="text-indigo-400" />,
    title: 'Publish everywhere at once',
    body: 'Upload a video once and post it to every connected platform, each with its own title, caption, and settings.',
  },
  {
    icon: <FaCalendarDays aria-hidden className="text-indigo-400" />,
    title: 'Schedule on a calendar',
    body: 'Plan weeks ahead with a drag-and-drop calendar. Timezone-aware scheduling means posts go out exactly when your audience is watching.',
  },
  {
    icon: <FaClapperboard aria-hidden className="text-indigo-400" />,
    title: 'Edit without leaving the app',
    body: 'Trim, merge, and caption clips in the built-in editor. One project renders to 9:16, 16:9, and 1:1 automatically.',
  },
  {
    icon: <FaWandMagicSparkles aria-hidden className="text-indigo-400" />,
    title: 'Validation before you post',
    body: 'Duration, size, and aspect-ratio rules are checked per platform at schedule time — not after a failed upload.',
  },
  {
    icon: <FaShieldHalved aria-hidden className="text-indigo-400" />,
    title: 'Connections that stay healthy',
    body: 'Account tokens are encrypted, refreshed automatically in the background, and flagged before they expire.',
  },
  {
    icon: <FaBell aria-hidden className="text-indigo-400" />,
    title: 'Know when something needs you',
    body: 'Failed publishes and expiring connections trigger instant alerts, so nothing silently falls through.',
  },
];

const steps = [
  { n: '1', title: 'Connect your accounts', body: 'Link YouTube, TikTok and more with one click each.' },
  { n: '2', title: 'Upload & polish', body: 'Drop in your video, trim it, add a thumbnail.' },
  { n: '3', title: 'Schedule & relax', body: 'Pick times per platform — publishing runs itself.' },
];

export default function LandingPage() {
  const { data: user } = useCurrentUserQuery();
  const cta = user
    ? { to: '/dashboard', label: 'Open dashboard' }
    : { to: '/login', label: 'Get started' };

  return (
    <div className="min-h-screen bg-gray-950 text-gray-100">
      {/* Header */}
      <header className="border-b border-gray-800/60">
        <div className="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
          <span className="text-lg font-semibold text-white">Content Studio</span>
          <nav aria-label="Main" className="flex items-center gap-6">
            <a href="#features" className="hidden text-sm text-gray-400 hover:text-gray-200 sm:block">
              Features
            </a>
            <a href="#how-it-works" className="hidden text-sm text-gray-400 hover:text-gray-200 sm:block">
              How it works
            </a>
            <Link
              to={cta.to}
              className="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-400"
            >
              {user ? 'Dashboard' : 'Sign in'}
            </Link>
          </nav>
        </div>
      </header>

      <main>
        {/* Hero */}
        <section className="relative overflow-hidden" aria-labelledby="hero-heading">
          <div
            aria-hidden
            className="pointer-events-none absolute inset-x-0 top-0 h-[28rem] bg-[radial-gradient(ellipse_at_top,rgba(99,102,241,0.25),transparent_60%)]"
          />
          <div className="relative mx-auto max-w-6xl px-4 pb-20 pt-24 text-center sm:pt-32">
            <p className="mx-auto mb-4 w-fit rounded-full border border-indigo-500/30 bg-indigo-500/10 px-3 py-1 text-xs font-medium text-indigo-300">
              One video. Every platform.
            </p>
            <h1 id="hero-heading" className="mx-auto max-w-3xl text-4xl font-bold tracking-tight text-white sm:text-6xl">
              Create once, publish{' '}
              <span className="bg-gradient-to-r from-indigo-400 to-fuchsia-400 bg-clip-text text-transparent">
                everywhere
              </span>
            </h1>
            <p className="mx-auto mt-6 max-w-2xl text-lg text-gray-400">
              Content Studio is your single workspace to edit, schedule, and publish video
              content to YouTube, TikTok, Instagram, and Facebook — without juggling four
              dashboards.
            </p>
            <div className="mt-10 flex items-center justify-center gap-4">
              <Link
                to={cta.to}
                className="rounded-md bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 hover:bg-indigo-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-400"
              >
                {cta.label}
              </Link>
              <a
                href="#features"
                className="rounded-md border border-gray-700 px-6 py-3 text-sm font-semibold text-gray-200 hover:bg-gray-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-500"
              >
                See features
              </a>
            </div>

            {/* Platforms */}
            <ul className="mt-16 flex items-center justify-center gap-8 sm:gap-12" aria-label="Supported platforms">
              {platforms.map((p) => (
                <li key={p.name} className="flex flex-col items-center gap-2">
                  <span className={`text-3xl sm:text-4xl ${p.color}`}>{p.icon}</span>
                  <span className="text-xs text-gray-500">{p.name}</span>
                </li>
              ))}
            </ul>
          </div>
        </section>

        {/* Features */}
        <section id="features" className="border-t border-gray-800/60 py-20" aria-labelledby="features-heading">
          <div className="mx-auto max-w-6xl px-4">
            <h2 id="features-heading" className="text-center text-3xl font-bold text-white">
              Everything between “done filming” and “it’s live”
            </h2>
            <p className="mx-auto mt-3 max-w-xl text-center text-gray-400">
              Built for creators who publish on multiple platforms and are tired of doing it
              by hand.
            </p>
            <div className="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
              {features.map((f) => (
                <article
                  key={f.title}
                  className="rounded-xl border border-gray-800 bg-gray-900/60 p-6 transition-colors hover:border-indigo-500/40"
                >
                  <div className="flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-500/10 text-lg">
                    {f.icon}
                  </div>
                  <h3 className="mt-4 font-semibold text-white">{f.title}</h3>
                  <p className="mt-2 text-sm leading-relaxed text-gray-400">{f.body}</p>
                </article>
              ))}
            </div>
          </div>
        </section>

        {/* How it works */}
        <section id="how-it-works" className="border-t border-gray-800/60 py-20" aria-labelledby="how-heading">
          <div className="mx-auto max-w-6xl px-4">
            <h2 id="how-heading" className="text-center text-3xl font-bold text-white">
              How it works
            </h2>
            <ol className="mx-auto mt-12 grid max-w-4xl gap-8 sm:grid-cols-3">
              {steps.map((s) => (
                <li key={s.n} className="text-center">
                  <div className="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-indigo-600 text-lg font-bold text-white">
                    {s.n}
                  </div>
                  <h3 className="mt-4 font-semibold text-white">{s.title}</h3>
                  <p className="mt-2 text-sm text-gray-400">{s.body}</p>
                </li>
              ))}
            </ol>
          </div>
        </section>

        {/* Final CTA */}
        <section className="border-t border-gray-800/60 py-20" aria-labelledby="cta-heading">
          <div className="mx-auto max-w-3xl px-4 text-center">
            <h2 id="cta-heading" className="text-3xl font-bold text-white">
              Ready to take publishing off your plate?
            </h2>
            <p className="mt-3 text-gray-400">
              Connect your first account in under a minute.
            </p>
            <Link
              to={cta.to}
              className="mt-8 inline-block rounded-md bg-indigo-600 px-8 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 hover:bg-indigo-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-400"
            >
              {cta.label}
            </Link>
          </div>
        </section>
      </main>

      <footer className="border-t border-gray-800/60 py-8">
        <div className="mx-auto flex max-w-6xl flex-col items-center justify-between gap-3 px-4 text-sm text-gray-500 sm:flex-row">
          <span>© {new Date().getFullYear()} Content Studio</span>
          <span>Publish to YouTube · TikTok · Instagram · Facebook</span>
        </div>
      </footer>
    </div>
  );
}
