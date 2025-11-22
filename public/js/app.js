// public/js/app.js

function showToast(message, type = 'info') {
    const container = document.getElementById('toast-container');
    if (!container) {
        const newContainer = document.createElement('div');
        newContainer.id = 'toast-container';
        newContainer.className = 'toast-container';
        document.body.appendChild(newContainer);
        return showToast(message, type);
    }

    const toast = document.createElement('div');
    toast.className = 'toast';
    
    let color = 'var(--primary)';
    if (type === 'success') color = 'var(--secondary)';
    if (type === 'error') color = 'var(--danger)';
    if (type === 'warning') color = 'var(--accent)';

    toast.style.borderLeftColor = color;
    toast.innerHTML = `
        <div style="width: 8px; height: 8px; background: ${color}; border-radius: 50%;"></div>
        <span style="font-weight: 500;">${message}</span>
    `;

    container.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(100%)';
        toast.style.transition = 'all 0.3s ease-in';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

async function apiRequest(url, method = 'GET', body = null) {
    try {
        const options = {
            method,
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        };
        if (body) options.body = JSON.stringify(body);

        const response = await fetch(url, options);
        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Something went wrong');
        }
        return data;
    } catch (error) {
        showToast(error.message, 'error');
        throw error;
    }
}
