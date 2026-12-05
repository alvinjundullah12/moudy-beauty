import { MoudiProvider } from '@/lib/store';
import MoudiApp from '@/components/MoudiApp';

export default function HomePage() {
  return (
    <MoudiProvider>
      <MoudiApp />
    </MoudiProvider>
  );
}
