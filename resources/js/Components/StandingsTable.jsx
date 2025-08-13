import { useEffect, useState } from 'react';

export default function StandingsTable() {
    const [rows, setRows] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(()=>{
        (async ()=>{
            try {
                const res = await fetch('/api/standings');
                const data = await res.json();
                setRows(data);
            } finally {
                setLoading(false);
            }
        })();
    },[]);

    if (loading) return <div>Stand laden…</div>;

    return (
        <div className="max-w-5xl mx-auto p-4">
            <h1 className="text-xl font-semibold mb-3">Stand</h1>
            <div className="overflow-x-auto border rounded">
                <table className="min-w-full text-sm">
                    <thead className="bg-gray-100">
                    <tr>
                        <th className="px-3 py-2 text-left">#</th>
                        <th className="px-3 py-2 text-left">Naam</th>
                        <th className="px-3 py-2">Start Moy.</th>
                        <th className="px-3 py-2">Te maken</th>
                        <th className="px-3 py-2">Atl. partijen</th>
                        <th className="px-3 py-2">Atl. brt.</th>
                        <th className="px-3 py-2">Gemaakte Car.</th>
                        <th className="px-3 py-2">HS</th>
                        <th className="px-3 py-2">Gem. Moy.</th>
                        <th className="px-3 py-2">% Moy.</th>
                        <th className="px-3 py-2">% Car.</th>
                        <th className="px-3 py-2">MP</th>
                    </tr>
                    </thead>
                    <tbody>
                    {rows.map((r)=>(
                        <tr key={r.player_id} className="border-t">
                            <td className="px-3 py-2">{r.ranking}</td>
                            <td className="px-3 py-2">{r.name}</td>
                            <td className="px-3 py-2 text-right">{r.start_moy.toFixed(3)}</td>
                            <td className="px-3 py-2 text-right">{r.tm}</td>
                            <td className="px-3 py-2 text-right">{r.aantal_partijen}</td>
                            <td className="px-3 py-2 text-right">{r.totaal_beurten}</td>
                            <td className="px-3 py-2 text-right">{r.totaal_car}</td>
                            <td className="px-3 py-2 text-right">{r.hs}</td>
                            <td className="px-3 py-2 text-right">{r.avg_moy.toFixed(3)}</td>
                            <td className="px-3 py-2 text-right">{r.perc_moy.toFixed(1)}</td>
                            <td className="px-3 py-2 text-right">{r.perc_car.toFixed(1)}</td>
                            <td className="px-3 py-2 text-right">{r.mp}</td>
                        </tr>
                    ))}
                    </tbody>
                </table>
            </div>
        </div>
    );
}
