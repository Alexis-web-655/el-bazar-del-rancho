import alertify from 'alertifyjs';

export function useNotifier() {
    const success = (message: string): void => alertify.success(message);
    const warning = (message: string): void => alertify.warning(message);
    const error = (message: string): void => alertify.error(message);
    const confirm = (title: string, message: string, action: () => void): void => {
        alertify.confirm(title, message, action, () => undefined);
    };

    return { success, warning, error, confirm };
}
