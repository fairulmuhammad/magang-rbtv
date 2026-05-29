#!/usr/bin/env python3
import json
from pathlib import Path
import matplotlib.pyplot as plt
import datetime

RESULTS = Path('docs/ta/finalize/appendix/k6/results.json')
OUT_DIR = RESULTS.parent

def parse_results(path):
    durations = []
    times = []
    req_counts = []
    req_times = []
    with open(path, 'r') as f:
        for line in f:
            line = line.strip()
            if not line:
                continue
            try:
                obj = json.loads(line)
            except Exception:
                continue
            metric = obj.get('metric')
            data = obj.get('data')
            if metric == 'http_req_duration':
                # value is ms in k6
                value = data.get('value')
                t = data.get('time')
                if isinstance(value, (int, float)):
                    try:
                        ts = datetime.datetime.fromisoformat(t.replace('Z','+00:00'))
                    except Exception:
                        ts = None
                    durations.append(value)
                    times.append(ts)
            if metric == 'http_reqs' and data.get('type') == 'Point' or metric == 'http_reqs':
                # collect request points
                try:
                    t = data.get('time')
                    req_times.append(datetime.datetime.fromisoformat(t.replace('Z','+00:00')))
                    req_counts.append(data.get('value', 1))
                except Exception:
                    pass
    # filter out any None durations
    clean = [(t, d) for t, d in zip(times, durations) if d is not None]
    if clean:
        times, durations = zip(*clean)
        durations = list(durations)
        times = list(times)
    else:
        durations = []
        times = []
    return durations, times, req_times, req_counts

def plot_hist(durations, out):
    if not durations:
        print('No durations to plot')
        return
    plt.figure(figsize=(8,4))
    plt.hist([d/1000.0 for d in durations], bins=30)
    plt.xlabel('Duration (s)')
    plt.ylabel('Count')
    plt.title('k6 http_req_duration distribution')
    plt.tight_layout()
    plt.savefig(out)
    plt.close()

def plot_time_series(req_times, req_counts, durations_times, durations, out):
    plt.figure(figsize=(10,4))
    if req_times:
        # cumulative requests over time
        xs = req_times
        ys = list(range(1, len(req_times)+1))
        plt.step(xs, ys, where='post', label='Cumulative requests')
    if durations_times and durations:
        plt.twinx()
    # secondary: plot durations as scatter
    try:
        import matplotlib.dates as mdates
        fig, ax1 = plt.subplots(figsize=(10,4))
        if req_times:
            ax1.step(req_times, list(range(1, len(req_times)+1)), where='post', label='Cumulative requests')
            ax1.set_xlabel('Time')
            ax1.set_ylabel('Cumulative requests')
        if durations_times and durations:
            ax2 = ax1.twinx()
            ax2.scatter(durations_times, [d/1000.0 for d in durations], color='C1', s=10, label='Duration (s)')
            ax2.set_ylabel('Duration (s)')
        ax1.xaxis.set_major_formatter(mdates.DateFormatter('%H:%M:%S'))
        fig.autofmt_xdate()
        plt.title('k6 requests and durations over time')
        fig.tight_layout()
        fig.savefig(out)
        plt.close(fig)
    except Exception as e:
        print('Failed to plot time series:', e)

def main():
    durations, durations_times, req_times, req_counts = parse_results(RESULTS)
    OUT_DIR.mkdir(parents=True, exist_ok=True)
    hist_out = OUT_DIR / 'latency_hist.png'
    ts_out = OUT_DIR / 'time_series.png'
    plot_hist(durations, hist_out)
    plot_time_series(req_times, req_counts, durations_times, durations, ts_out)
    print('Wrote', hist_out, ts_out)

if __name__ == '__main__':
    main()
