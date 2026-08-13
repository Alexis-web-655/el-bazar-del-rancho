import alertify from 'alertifyjs';

export function useNotifier() {
    const success = (message: string): void => alertify.success(message);
    const warning = (message: string): void => alertify.warning(message);

    return { success, warning };
}
