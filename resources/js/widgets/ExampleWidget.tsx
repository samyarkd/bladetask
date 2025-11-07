import { useState } from 'react';

interface ExampleWidgetProps {
    heading?: string;
    initialCount?: number;
}

export default function ExampleWidget({ heading = 'React Widget', initialCount = 0 }: ExampleWidgetProps) {
    const [count, setCount] = useState(initialCount);

    return (
        <div className="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <h3 className="text-lg font-semibold text-slate-800">{heading}</h3>
            <p className="mt-2 text-slate-600">This portion is rendered with React while the rest of the page can stay in Blade + Alpine.</p>

            <div className="mt-4 flex items-center gap-3">
                <button
                    type="button"
                    className="rounded bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-500"
                    onClick={() => setCount((value) => value + 1)}
                >
                    Increment
                </button>
                <span className="text-sm text-slate-700">Count: {count}</span>
            </div>
        </div>
    );
}
