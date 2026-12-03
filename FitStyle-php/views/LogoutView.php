<?php
/*
FitStyle
*/
namespace app\views;
use app\models\LogoutModel;

class LogoutView
{
    public function show(): void
    {
        try {
            $model = new LogoutModel();
            $model->logoutUser();
        } catch (\Exception $e) {
            echo "Error: " . $e->getMessage();
        } finally {
            if (isset($model)) {
                $this->performFinalCleanup($model);
            }
        }
    }
    private function performFinalCleanup(LogoutModel $model): void
    {
        try {
            $model->closeResources();
        } catch (\Exception $e) {
            echo "Cleanup Error: " . $e->getMessage();
        }
    }
}
//