/*
 * Task-Graph (Businesspilot 2.0)
 * Zeigt Aufgaben und Abhaengigkeiten des Meetings als interaktiven Graphen.
 * Datenquelle ist ausschliesslich der persistierte Aufgabenstand
 * (/meetings/{id}/tasks.json) - der Graph ist Darstellung, keine zweite Wahrheit.
 */
const graphContainer = document.querySelector('[data-meeting-graph]');
if (graphContainer) {
    const tasksUrl = graphContainer.dataset.tasksUrl;

    const statusColor = {
        planned: '#cbd5e1',
        queued: '#93c5fd',
        running: '#3b82f6',
        waiting_for_input: '#fbbf24',
        waiting_for_approval: '#f59e0b',
        completed: '#34d399',
        failed: '#f87171',
        cancelled: '#94a3b8',
        blocked: '#a78bfa',
    };

    const render = (cy, tasks) => {
        const nodes = tasks.map((task) => ({
            data: {
                id: String(task.id),
                label: `${task.title}\n(${task.agent} · ${task.status})`,
                status: task.status,
            },
        }));
        const edges = [];
        for (const task of tasks) {
            for (const depId of task.depends_on) {
                edges.push({data: {source: String(depId), target: String(task.id)}});
            }
        }

        cy.json({elements: [...nodes, ...edges]});
        cy.layout({name: 'breadthfirst', roots: nodes.filter((n) => !taskHasDeps(tasks, n.data.id)).map((n) => n.data.id), animate: true}).run();
    };

    const taskHasDeps = (tasks, id) => tasks.find((t) => String(t.id) === id && t.depends_on.length > 0) !== undefined;

    Promise.all([import('cytoscape'), fetch(tasksUrl).then((r) => r.json())])
        .then(([cytoscapeModule, data]) => {
            const cytoscape = cytoscapeModule.default;
            const cy = cytoscape({
                container: graphContainer,
                style: [
                    {selector: 'node', style: {
                        'background-color': (ele) => statusColor[ele.data('status')] ?? '#cbd5e1',
                        'label': 'data(label)',
                        'color': '#0f172a',
                        'font-size': 10,
                        'text-valign': 'center',
                        'text-halign': 'center',
                        'width': 90,
                        'height': 90,
                        'shape': 'round-rectangle',
                    }},
                    {selector: 'edge', style: {
                        'width': 2,
                        'line-color': '#94a3b8',
                        'target-arrow-shape': 'triangle',
                        'curve-style': 'bezier',
                    }},
                ],
            });
            render(cy, data.tasks);

            // Live-Aktualisierung, wenn der Stream neue Events meldet
            document.addEventListener('meeting:updated', () => {
                fetch(tasksUrl)
                    .then((r) => r.json())
                    .then((update) => render(cy, update.tasks))
                    .catch(() => {});
            });
        })
        .catch(() => {
            graphContainer.insertAdjacentHTML('afterbegin',
                '<p class="text-sm text-slate-400">Graph konnte nicht geladen werden (offline?). Die Aufgabenliste bleibt vollständig nutzbar.</p>');
        });
}
