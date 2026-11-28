<?php

namespace App\Livewire\Concerns;

/**
 * Trait dùng chung giúp các Livewire Component phát Toast đồng bộ
 * thông qua window.moNotify (event 'mo-toast') và làm mới chuông thông báo.
 */
trait HasUnifiedNotifications
{
    protected function notifyToast(string $message, string $type = 'success', string $title = ''): void
    {
        $normalized = match (strtolower($type)) {
            'danger', 'error' => 'error',
            'warning'         => 'warning',
            'info'            => 'info',
            default           => 'success',
        };

        $this->dispatch('mo-toast', message: $message, type: $normalized, title: $title);
    }

    protected function setUnifiedFlash(string $message, string $type = 'success', string $title = ''): void
    {
        if (property_exists($this, 'flashMessage')) {
            $this->flashMessage = $message;
        }
        if (property_exists($this, 'flashType')) {
            $this->flashType = $type;
        }
        if ($type === 'danger' || $type === 'error') {
            if (property_exists($this, 'flashError')) {
                $this->flashError = $message;
            }
        } elseif (property_exists($this, 'flashSuccess')) {
            $this->flashSuccess = $message;
        }

        $this->notifyToast($message, $type, $title);
    }
}
