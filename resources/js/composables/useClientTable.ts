import { computed, ref, watch, type Ref } from 'vue';

export function useClientTable<T>(source: () => T[], pageSize = 10) {
    const page = ref(1);
    const size = ref(pageSize);
    const rows: Ref<T[]> = computed(source);
    const pages = computed(() => Math.max(1, Math.ceil(rows.value.length / size.value)));
    const start = computed(() => (page.value - 1) * size.value);
    const end = computed(() => Math.min(start.value + size.value, rows.value.length));
    const visibleRows = computed(() => rows.value.slice(start.value, end.value));
    const go = (value: number): void => { page.value = Math.min(Math.max(value, 1), pages.value); };
    watch([rows, size], () => go(1));

    return { page, size, rows, pages, start, end, visibleRows, go };
}
